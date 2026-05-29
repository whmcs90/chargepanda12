<?php

namespace App\Services;

use App\DataTransferObjects\DownloadableItem;
use App\Models\License;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

class DownloadAccessService
{
    /**
     * unexpected side effect: this service does NOT handle fetching orders.
     * It expects a collection of Orders and processes them.
     */

    public function getDownloadsForUser(User $user): Collection
    {
        $orders = $user->orders()
            ->where('status', getConstant('ORDER_STATUS_COMPLETED'))
            ->with([
                'items.purchasable.plan.product',
                'items.purchasable.plan.bundleProducts.files',
                'items.product.files',
                'subscription',
            ])
            ->get();

        return $this->mapOrdersToDownloadableItems($orders, $user->id);
    }

    public function mapOrdersToDownloadableItems(Collection $orders, int $userId): Collection
    {
        $downloads = collect();

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if ($item->purchasable_type !== 'App\\Models\\PricingTier') {
                    continue;
                }

                $plan    = $item->purchasable?->plan;
                $product = $item->purchasable?->product;

                if (!$product) {
                    continue;
                }

                if ($product->isBundle()) {
                    // Expand bundle into one DownloadableItem per included product.
                    // Child products' individual support policies are irrelevant — access is
                    // governed entirely by the bundle's own policy (already on the order).
                    foreach ($plan->bundleProducts as $includedProduct) {
                        if ($includedProduct->files->isEmpty()) {
                            continue;
                        }
                        $child = $this->createDownloadableItem($order, $item, $includedProduct, $userId);
                        $child->bundleProduct = $product;
                        // Override: use the bundle's policy context, not the child's own policy.
                        $bundleSupportPolicy = $product->supportPolicy;
                        $child->hasPolicy    = $bundleSupportPolicy && $bundleSupportPolicy->enabled;
                        $downloads->push($child);
                    }
                } else {
                    if ($product->files->isEmpty()) {
                        continue;
                    }
                    $downloads->push($this->createDownloadableItem($order, $item, $product, $userId));
                }
            }
        }

        return $downloads->sortByDesc(fn(DownloadableItem $item) => $item->order->created_at);
    }

    private function createDownloadableItem(Order $order, $item, $product, int $userId): DownloadableItem
    {
        $supportPolicy = $product->supportPolicy;
        $pricingTier = $item->purchasable;
        
        // Determine Subscription Context
        $plan = $pricingTier->plan;
        $isSubscription = $plan && $plan->billing_type == getConstant('BILLING_SUBSCRIPTION');
        
        $subscription = null;
        $subscriptionActive = false;
        $status = 'active';

        if ($isSubscription && $order->subscription_id) {
            $subscription = $order->subscription;
            $subscriptionActive = $subscription && in_array($subscription->status, [
                getConstant('SUBSCRIPTION_STATUS_ACTIVE'),
                getConstant('SUBSCRIPTION_STATUS_TRIAL')
            ]);
            $status = $subscription->status;
        }

        // Calculate Support Expiry
        $supportExpiry = $this->calculateSupportExpiry($order, $supportPolicy, $isSubscription);
        
        // Determine Status based on expiry (if not subscription)
        if (!$isSubscription) {
             if ($supportExpiry && $supportExpiry->isPast()) {
                $status = 'expired';
             }
        }

        // Resolve Versions
        $allFiles = $product->files;
        $latestOverallVersion = $allFiles->first(); // Assuming default sort is correct, otherwise sortByDesc('released_at')
        $accessVersion = $this->determineAccessVersion($allFiles, $supportExpiry, $supportPolicy, $isSubscription, $subscriptionActive);

        // Get License
        $license = License::where('order_id', $order->id)
            ->where('user_id', $userId)
            ->first();

        return new DownloadableItem(
            product: $product,
            order: $order,
            latestVersion: $latestOverallVersion,
            accessVersion: $accessVersion,
            status: $status,
            supportExpiryDate: $supportExpiry,
            licenseKey: $license?->license_key,
            isSubscription: $isSubscription,
            hasPolicy: $supportPolicy && $supportPolicy->enabled,
            purchasable: $pricingTier
        );
    }

    private function calculateSupportExpiry(Order $order, $supportPolicy, bool $isSubscription)
    {
        return $order->support_expires_at;
    }

    private function determineAccessVersion($allFiles, $supportExpiry, $supportPolicy, bool $isSubscription, bool $subscriptionActive)
    {
        $latestOverallVersion = $allFiles->first();

        // 1. If unlimited access (No policy OR Active Subscription), return latest
        if ((!$supportPolicy || !$supportPolicy->enabled) || ($isSubscription && $subscriptionActive)) {
            return $latestOverallVersion;
        }

        // 2. Otherwise find latest version released BEFORE expiry
        $latestAccessible = null;
        
        foreach ($allFiles as $file) {
            // If file has no release date, it's usually safe to assume accessible or check legacy logic
            // Converting null released_at to 'always' or 'never' depends on business logic. 
            // Assuming here: if date exists, check it.
            
            if (!$supportExpiry || !$file->released_at || $file->released_at->lessThanOrEqualTo($supportExpiry)) {
                if (!$latestAccessible || ($file->released_at && $file->released_at->greaterThan($latestAccessible->released_at))) {
                    $latestAccessible = $file;
                }
            }
        }

        return $latestAccessible;
    }
}
