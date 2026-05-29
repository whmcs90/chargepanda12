<?php
namespace App\Services;

use App\Models\BillingAddress;
use App\Models\License;
use App\Models\Order;
use App\Models\PricingTier;
use App\Models\User;
use App\Repositories\OrderRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use App\Services\CustomFieldService;

class OrderService
{
    protected $orderRepository;
    protected $subscriptionService;

    public function __construct(OrderRepository $orderRepository, SubscriptionService $subscriptionService)
    {
        $this->orderRepository = $orderRepository;
        $this->subscriptionService = $subscriptionService;
    }

    public function __call($method, $arguments)
    {
        if (method_exists($this->orderRepository, $method)) {
            return call_user_func_array([$this->orderRepository, $method], $arguments);
        }

        throw new \BadMethodCallException("Method {$method} does not exist.");
    }

    /**
     * @throws \Exception
     */
    public function create(CartService $cartData, $formData, $userId)
    {
        $orderData = [
            'user_id' => $userId,
            'order_type' => $cartData->getCartType(),
            'status' => !isset($formData['status']) ? getConstant('ORDER_STATUS_PENDING') : $formData['status'],
            'discount_amount' => $cartData->discountAmount(false),
            'discount_code' => session('coupon_code'),
            'on_subtotal' => session('on_subtotal', false),
            'tax_amount' => $cartData->tax(),
            'tax_rate' => get_tax_rate(),
            'subtotal' => $cartData->getSubtotal(false),
            'total' => $cartData->getTotal(false),
            'currency' => setting('currency', 'USD'),
            'payment_method' => $formData['payment_method'] ?? 'free',
            'customer_ip_address' => bwpc_get_client_ip(),
        ];

        $order = $this->orderRepository->create($orderData);

        $customFieldService = app(CustomFieldService::class);
        $customFieldValues  = $formData['custom_fields'] ?? [];

        foreach ($cartData->getCartItems() as $row) {
            // Check if the model is null (setup fees)
            if ($row->model === null) {
                $order->items()->create([
                    'name' => $row->name,
                    'price' => $row->price,
                    'quantity' => $row->qty ?? 1,
                ]);
                continue;
            }

            // The Eloquent model representing the purchased item (Plan, Addon, Product, etc.)
            $model = $row->model;

            // Because you’re using polymorphic fields, you store the model’s class and ID
            $purchasableType = get_class($model);    // e.g. ‘App\\Models\\Plan’
            $purchasableId   = $model->id;          // e.g. 7

            // Snapshot fields: names, prices at the time of purchase
            $itemName  = $row->name;              // e.g. "Basic Plan"
            // If your $row has a custom price or uses $model->price:
            $itemPrice = $row->price ?? $model->price;
            $quantity  = $row->qty ?? 1;

            // Snapshot the daily download limit from the plan at purchase time so
            // future admin changes to the plan do not affect this order.
            $dailyDownloadLimit = null;
            if ($model instanceof PricingTier) {
                $dailyDownloadLimit = $model->plan?->daily_download_limit;
            }

            // Now create the OrderItem via the relationship
            $orderItem = $order->items()->create([
                'purchasable_type'      => $purchasableType,
                'purchasable_id'        => $purchasableId,
                'name'                  => $itemName,
                'price'                 => $itemPrice,
                'quantity'              => $quantity,
                'daily_download_limit'  => $dailyDownloadLimit,
            ]);

            // Persist custom field values submitted for this cart row
            if (!empty($customFieldValues[$row->rowId])) {
                $product = $model instanceof PricingTier
                    ? $model->plan?->product
                    : ($model instanceof \App\Models\Product ? $model : null);

                if ($product && $product->hasCheckoutFields()) {
                    $customFieldService->saveFieldValues(
                        $orderItem,
                        $customFieldValues[$row->rowId],
                        $product->getCheckoutFields()
                    );
                }
            }
        }

        $product = $cartData->getCartItems()->first()->model->product;
        $downloads = $product->getMedia('attachments')->pluck('id')->toArray();

        if (sizeof($downloads) > 0) {
            $order->syncMedia($downloads, 'downloads');
        }

        $billingAddress = BillingAddress::whereUserId($order->user_id)->first();

        $billingInfoData = [
            'first_name' => $formData['billing']['first_name'] ?? $billingAddress->first_name,
            'last_name' => $formData['billing']['last_name'] ?? $billingAddress->last_name,
            'address' => $formData['billing']['address'] ?? $billingAddress->address,
            'city' => $formData['billing']['city'] ?? $billingAddress->city,
            'zip' => $formData['billing']['zip'] ?? $billingAddress->zip,
            'country_id' => $formData['billing']['country_id'] ?? $billingAddress->country_id,
            'state_id' => $formData['billing']['state_id'] ?? $billingAddress->state_id,
            'phone_number' => $formData['billing']['phone_number'] ?? $billingAddress->phone_number ?? null,
        ];

        $order->billingInfo()->create($billingInfoData);

        if (!$order->user->billingAddress) {
            $order->user->billingAddress()->create($billingInfoData);
        }

        if ($cartData->hasSubscriptionItems()) {
            $this->subscriptionService->createSubscription($order);
        }

        if ((float) $order->total <= 0) {
            $this->handlePostPaymentFlow($order, getConstant('ORDER_STATUS_COMPLETED'));
        }

        $cartData->destroy();

        Session::put('order', $order->id);
        Session::save();

        return $order;
    }

    public function update($order, $key, $value): void
    {
        $this->orderRepository->update($order, $key, $value);
    }

    /**
     * @throws \Exception
     */
    public function handlePostPaymentFlow($order, $newStatus): void
    {
        // 1. Handle State Transition (Triggered only on change)
        if ($order->status != $newStatus) {
            
            // Validate status transition for the order
            // if (!$order->canTransitionTo($newStatus)) {
                // throw new \Exception("Invalid status transition for Order #{$order->id}.");
            // }

            $this->orderRepository->update($order, 'status', $newStatus);

            // If the order is related to a subscription, update the subscription status
            if ($order->subscription_id) {
                $this->subscriptionService->updateSubscriptionStatus($order);
            }
        }

        // 2. Handle State Enforcement (Always runs for target state, Idempotent)
        // Ensures license exists if order is COMPLETED, regardless of whether
        // it just transitioned or was already there.
        if ((int)$newStatus === getConstant('ORDER_STATUS_COMPLETED')) {
            $this->assignLicense($order);

            // Set support expiry date for the order
            $order->refresh(); // Ensure we have latest data
            $this->setSupportExpiryForOrder($order);

            event(new \App\Events\OrderCompleted($order));
        }
    }

    /**
     * @throws \Exception
     */
    public function getOrderById($orderId, $userId = null)
    {
        $order = $this->orderRepository->getOrderById($orderId, $userId);

        if (!$order) {
            throw new ModelNotFoundException('Order not found');
        }

        return $order;
    }

    public function getOrderByEncryptedId($orderId)
    {
        $order = $this->orderRepository->getOrderByEncryptedId($orderId);

        if (!$order) {
            throw new ModelNotFoundException('Order not found');
        }

        return $order;
    }

    private function assignLicense(Order $order): void
    {
        if (License::where('order_id', $order->id)->exists()) {
            return;
        }

        // Must have valid pricing tier
        $licensableItem = $order->items->firstWhere('purchasable_type', PricingTier::class);

        if (!$licensableItem) {
            return;
        }

        if (!$licensableItem->purchasable->plan->is_licensable) {
            return;
        }

        $plan = $licensableItem->purchasable->plan;

        // Calculate expiry
        $expiryDate = null;

        if ($plan->billing_type == getConstant('BILLING_ONETIME') &&
            $plan->license_validity != getConstant('LICENSE_VALIDITY_NO_EXPIRY')) {
            $duration = $plan->license_validity_duration;
            $unit = $plan->license_validity_unit;

            $expiryDate = match ((int)$unit) {
                getConstant('LICENSE_VALIDITY_DAYS') => now()->addDays($duration),
                getConstant('LICENSE_VALIDITY_WEEKS') => now()->addWeeks($duration),
                getConstant('LICENSE_VALIDITY_MONTHS') => now()->addMonths($duration),
                getConstant('LICENSE_VALIDITY_YEARS') => now()->addYears($duration),
                default => null,
            };
        }

        License::create([
            'license_key' => app(LicenseKeyGeneratorService::class)->generate($order->user_id, $order->id),
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'product_name' => $licensableItem->name,
            'expiry_date' => $expiryDate,
        ]);
    }

    public function getProductFilesFromOrder($order)
    {
        $purchasedPlanIds = [];

        // Collect all plan IDs from purchased PricingTiers
        foreach ($order->items as $item) {
            if ($item->purchasable_type == 'App\Models\PricingTier') {
                $purchasedPlanIds[] = $item->purchasable->plan_id;
            }
        }

        $productFiles = collect();

        // 2. Loop through purchased items
        foreach ($order->items as $item) {
            if ($item->purchasable_type === 'App\Models\PricingTier') {
                $product = $item->purchasable_product;
                if (!$product) {
                    continue; // Skip safely if product/plan is missing
                }
                
                $supportPolicy = $product->supportPolicy;

                // 3. Calculate support expiry date
                $supportExpiry = null;
                if ($supportPolicy && $supportPolicy->enabled && $item->purchasable->billing_cycle == getConstant('BILLING_ONETIME') ) {
                    $duration = $supportPolicy->support_duration;

                    $supportExpiry = match ((int) $supportPolicy->support_duration_unit) {
                        1 => $order->created_at->copy()->addDays($duration),
                        2 => $order->created_at->copy()->addWeeks($duration),
                        3 => $order->created_at->copy()->addMonths($duration),
                        4 => $order->created_at->copy()->addYears($duration),
                        default => null,
                    };
                }

                foreach ($product->files as $file) {
                    $releasedAfterSupport = false;
                    $supportExpiryDate = null;

                    if (
                        $supportExpiry &&
                        $file->released_at &&
                        $file->released_at->greaterThan($supportExpiry)
                    ) {
                        $releasedAfterSupport = true;
                        $supportExpiryDate = $supportExpiry->toDateString();
                    }

                    // Attach flag
                    $file->support_expired = $releasedAfterSupport;
                    $file->support_expiry_date = $supportExpiryDate;

                    $productFiles->push($file);
                }
            }
        }

        return $productFiles->filter(function ($file) use ($purchasedPlanIds) {
            return $file->is_global || $file->plans->pluck('id')->intersect($purchasedPlanIds)->isNotEmpty();
        });
    }

    public function getProductDetailsFromOrder($order): array
    {
        $details = [
            'product' => null,
            'product_id' => null,
            'plan' => null,
            'plan_id' => null,
            'pricingTier' => null,
            'pricing_tier_id' => null,
        ];

        foreach ($order->items as $item) {
            if ($item->purchasable_type === 'App\Models\PricingTier') {
                $details['pricingTier'] = $item->purchasable;
                $details['pricing_tier_id'] = $item->purchasable?->id;
                $details['plan'] = $item->purchasable?->plan;
                $details['plan_id'] = $item->purchasable?->plan?->id;
                $details['product'] = $item->purchasable?->plan?->product;
                $details['product_id'] = $item->purchasable?->plan?->product?->id;
                break;
            }
        }

        return $details;
    }

    /**
     * Calculate and set support expiry date for an order.
     * Only applies to one-time purchases with enabled support policies.
     *
     * @param Order $order
     * @return void
     */
    public function setSupportExpiryForOrder(Order $order): void
    {
        // Get the purchasable (PricingTier) from order items
        $firstItem = $order->items->first();
        if (!$firstItem) {
            return;
        }

        $pricingTier = $firstItem->purchasable;
        
        if (!$pricingTier) {
            return;
        }

        $product = $firstItem->purchasable_product;
             
        if (!$product) {
            return;
        }
        
        $supportPolicy = $product->supportPolicy;
        
        // Only set for products with enabled support policies
        if (!$supportPolicy || !$supportPolicy->enabled) {
            return;
        }
        
        // Check if this is a subscription (no expiry date needed)
        // PricingTier has billing_cycle. ONE_TIME = 1.
        if ($pricingTier->billing_cycle != getConstant('BILLING_CYCLE_ONE_TIME')) {
            return; // Subscriptions have no expiry - support is active while subscribed
        }
        
        // Calculate expiry date based on support policy duration
        $duration = $supportPolicy->support_duration;
        $unit = (int) $supportPolicy->support_duration_unit;
        
        $supportExpiry = match ($unit) {
            getConstant('SUPPORT_DURATION_DAYS') => $order->created_at->copy()->addDays($duration),
            getConstant('SUPPORT_DURATION_WEEKS') => $order->created_at->copy()->addWeeks($duration),
            getConstant('SUPPORT_DURATION_MONTHS') => $order->created_at->copy()->addMonths($duration),
            getConstant('SUPPORT_DURATION_YEARS') => $order->created_at->copy()->addYears($duration),
            default => null,
        };
        
        if ($supportExpiry) {
            $order->update(['support_expires_at' => $supportExpiry]);
        }
    }

    /**
     * Get all downloads for a user, aggregated from their completed orders.
     * Returns structured data optimized for the downloads page.
     * Note: Shows all purchases, even if same product purchased multiple times
     * (e.g., one-time purchase + subscription).
     *
     * @param int $userId
     * @return Collection
     */
    public function getDownloadsForUser(int $userId): Collection
    {
        $user = User::find($userId);
        if (!$user) {
            return collect();
        }
        
        // Delegate to the specialized service
        return app(DownloadAccessService::class)->getDownloadsForUser($user);
    }
}
