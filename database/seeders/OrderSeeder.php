<?php

namespace Database\Seeders;

use App\Models\License;
use App\Models\Order;
use App\Models\PricingTier;
use App\Models\Product;
use App\Models\User;
use App\Services\LicenseKeyGeneratorService;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * OrderSeeder (Demo-safe, fully rewritten)
 *
 * Creates realistic orders for all three demo products:
 *  1. Simple Ebook Download      — 15 one-time completed orders
 *  2. Variable Server Software   — 20 completed (Personal + Professional) + 3 refunded + addons
 *  3. SaaS Project Manager       — 8 subscription initial orders (handled by SubscriptionSeeder)
 *
 * Key design decisions:
 *  - All OrderItems use real purchasable_type = PricingTier::class + real DB IDs
 *  - Licenses are created inline for all completed licensable orders
 *  - support_expires_at is set for Variable Software orders (6-month policy)
 *  - Orders are spread across demo customer users
 */
class OrderSeeder extends Seeder
{
    use WithoutModelEvents;

    private LicenseKeyGeneratorService $licenseGenerator;

    public function __construct(LicenseKeyGeneratorService $licenseGenerator)
    {
        $this->licenseGenerator = $licenseGenerator;
    }

    public function run(): void
    {
        $customerIds = User::whereHas('roles', fn($q) => $q->where('id', 2))
            ->where('id', '!=', 1) // exclude admin
            ->pluck('id')
            ->toArray();

        if (empty($customerIds)) {
            $this->command->warn('No customer users found. Run DemoSeeder first.');
            return;
        }

        $this->seedEbookOrders($customerIds);
        $this->seedVariableSoftwareOrders($customerIds);
        $this->seedHybridStorageOneTimeOrders($customerIds);
        $this->seedBundleOrders($customerIds);
    }

    // -------------------------------------------------------------------------
    // 1. Simple Ebook Download — 15 completed orders
    // -------------------------------------------------------------------------
    private function seedEbookOrders(array $customerIds): void
    {
        $product = Product::where('name', 'Simple Ebook Download')->first();
        if (!$product) return;

        $plan       = $product->plans()->first();
        $pricingTier = $plan?->pricingTiers()->first();
        if (!$pricingTier) return;

        $paymentMethods = ['stripe', 'paypal', 'offline_payments', 'braintree'];

        for ($i = 0; $i < 15; $i++) {
            $userId    = $customerIds[array_rand($customerIds)];
            $createdAt = Carbon::now()->subDays(rand(1, 30));
            $price     = (float) $pricingTier->price;

            $order = Order::create([
                'user_id'             => $userId,
                'order_reference'     => $this->orderRef(),
                'order_type'          => getConstant('BILLING_ONETIME'),
                'status'              => 1, // ORDER_STATUS_COMPLETED
                'discount_amount'     => 0,
                'tax_amount'          => 0,
                'tax_rate'            => 0,
                'subtotal'            => $price,
                'total'               => $price,
                'currency'            => 'USD',
                'payment_method'      => $paymentMethods[array_rand($paymentMethods)],
                'transaction_id'      => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'customer_ip_address' => '192.168.' . rand(1, 254) . '.' . rand(1, 254),
                'created_at'          => $createdAt,
                'updated_at'          => $createdAt,
            ]);

            $order->items()->create([
                'purchasable_type' => PricingTier::class,
                'purchasable_id'   => $pricingTier->id,
                'name'             => $product->name . ' — ' . $plan->name,
                'price'            => $price,
                'quantity'         => 1,
            ]);

            $this->createBillingInfo($order, $userId);

            // No license (not licensable), no downloads (no real file media in demo)
        }
    }

    // -------------------------------------------------------------------------
    // 2. Variable Server Software — Personal + Professional with licenses
    // -------------------------------------------------------------------------
    private function seedVariableSoftwareOrders(array $customerIds): void
    {
        $product = Product::where('name', 'Variable Server Software')->first();
        if (!$product) return;

        $personalPlan = $product->plans()->where('name', 'Personal License')->first();
        $proPlan      = $product->plans()->where('name', 'Professional License')->first();

        if (!$personalPlan || !$proPlan) return;

        $personalTier = $personalPlan->pricingTiers()->first();
        $proTier      = $proPlan->pricingTiers()->first();

        if (!$personalTier || !$proTier) return;

        $addon = $product->addons()->where('name', 'Professional Installation')->first();

        $paymentMethods = ['stripe', 'paypal', 'bank_transfer'];

        // --- 12 Personal License orders (completed + license created) ---
        for ($i = 0; $i < 12; $i++) {
            $userId    = $customerIds[array_rand($customerIds)];
            $createdAt = Carbon::now()->subDays(rand(1, 30));
            $price     = (float) $personalTier->price;
            $withAddon = ($i < 3) && $addon; // First 3 get the addon
            $addonPrice = $withAddon ? 40.00 : 0;

            $order = Order::create([
                'user_id'             => $userId,
                'order_reference'     => $this->orderRef(),
                'order_type'          => getConstant('BILLING_ONETIME'),
                'status'              => 1, // COMPLETED
                'discount_amount'     => 0,
                'tax_amount'          => 0,
                'tax_rate'            => 0,
                'subtotal'            => $price + $addonPrice,
                'total'               => $price + $addonPrice,
                'currency'            => 'USD',
                'payment_method'      => $paymentMethods[array_rand($paymentMethods)],
                'transaction_id'      => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'customer_ip_address' => '10.0.' . rand(1, 254) . '.' . rand(1, 254),
                // Support expires 6 months after order date
                'support_expires_at'  => $createdAt->copy()->addMonths(6),
                'created_at'          => $createdAt,
                'updated_at'          => $createdAt,
            ]);

            $order->items()->create([
                'purchasable_type'     => PricingTier::class,
                'purchasable_id'       => $personalTier->id,
                'name'                 => $product->name . ' — ' . $personalPlan->name,
                'price'                => $price,
                'quantity'             => 1,
                'daily_download_limit' => $personalPlan->daily_download_limit, // snapshot = 5
            ]);

            if ($withAddon) {
                $order->items()->create([
                    'purchasable_type' => \App\Models\Addon::class,
                    'purchasable_id'   => $addon->id,
                    'name'             => $addon->name,
                    'price'            => $addonPrice,
                    'quantity'         => 1,
                ]);
            }

            $this->createBillingInfo($order, $userId);

            // License: Personal = 1 year expiry
            License::create([
                'license_key'     => $this->licenseGenerator->generate($userId, $order->id),
                'user_id'         => $userId,
                'order_id'        => $order->id,
                'product_name'    => $product->name . ' — ' . $personalPlan->name,
                'expiry_date'     => $order->created_at->copy()->addYear(),
                'allowed_domains' => json_encode(['example.com']),
                'is_revoked'      => false,
            ]);
        }

        // --- 8 Professional License orders (completed + lifetime license) ---
        for ($i = 0; $i < 8; $i++) {
            $userId    = $customerIds[array_rand($customerIds)];
            $createdAt = Carbon::now()->subDays(rand(1, 30));
            $price     = (float) $proTier->price;

            $order = Order::create([
                'user_id'             => $userId,
                'order_reference'     => $this->orderRef(),
                'order_type'          => getConstant('BILLING_ONETIME'),
                'status'              => 1, // COMPLETED
                'discount_amount'     => 0,
                'tax_amount'          => 0,
                'tax_rate'            => 0,
                'subtotal'            => $price,
                'total'               => $price,
                'currency'            => 'USD',
                'payment_method'      => $paymentMethods[array_rand($paymentMethods)],
                'transaction_id'      => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'customer_ip_address' => '10.0.' . rand(1, 254) . '.' . rand(1, 254),
                'support_expires_at'  => $createdAt->copy()->addMonths(6),
                'created_at'          => $createdAt,
                'updated_at'          => $createdAt,
            ]);

            $order->items()->create([
                'purchasable_type'     => PricingTier::class,
                'purchasable_id'       => $proTier->id,
                'name'                 => $product->name . ' — ' . $proPlan->name,
                'price'                => $price,
                'quantity'             => 1,
                'daily_download_limit' => $proPlan->daily_download_limit, // snapshot = null (unlimited)
            ]);

            $this->createBillingInfo($order, $userId);

            // License: Professional = lifetime (null expiry)
            License::create([
                'license_key'     => $this->licenseGenerator->generate($userId, $order->id),
                'user_id'         => $userId,
                'order_id'        => $order->id,
                'product_name'    => $product->name . ' — ' . $proPlan->name,
                'expiry_date'     => null,
                'allowed_domains' => json_encode(['mysite.com', 'client1.com']),
                'is_revoked'      => false,
            ]);
        }

        // --- 3 Refunded orders (status=3) - Personal plan ---
        for ($i = 0; $i < 3; $i++) {
            $userId    = $customerIds[array_rand($customerIds)];
            $createdAt = Carbon::now()->subDays(rand(1, 25));
            $price     = (float) $personalTier->price;

            $order = Order::create([
                'user_id'             => $userId,
                'order_reference'     => $this->orderRef(),
                'order_type'          => getConstant('BILLING_ONETIME'),
                'status'              => 3, // REFUNDED
                'discount_amount'     => 0,
                'tax_amount'          => 0,
                'tax_rate'            => 0,
                'subtotal'            => $price,
                'total'               => $price,
                'currency'            => 'USD',
                'payment_method'      => $paymentMethods[array_rand($paymentMethods)],
                'transaction_id'      => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'customer_ip_address' => '10.0.' . rand(1, 254) . '.' . rand(1, 254),
                'created_at'          => $createdAt,
                'updated_at'          => $createdAt,
            ]);

            $order->items()->create([
                'purchasable_type' => PricingTier::class,
                'purchasable_id'   => $personalTier->id,
                'name'             => $product->name . ' — ' . $personalPlan->name,
                'price'            => $price,
                'quantity'         => 1,
            ]);

            $this->createBillingInfo($order, $userId);
            // No license for refunded orders
        }
    }

    // -------------------------------------------------------------------------
    // 3. Hybrid Cloud Storage — 5 One-time lifetime self-hosted licenses
    // -------------------------------------------------------------------------
    private function seedHybridStorageOneTimeOrders(array $customerIds): void
    {
        $product = Product::where('name', 'Hybrid Cloud Storage')->first();
        if (!$product) return;

        $plan = $product->plans()->where('name', 'Self-Hosted License')->first();
        if (!$plan) return;

        $pricingTier = $plan->pricingTiers()->first();
        if (!$pricingTier) return;

        $paymentMethods = ['stripe', 'paypal', 'bank_transfer'];

        for ($i = 0; $i < 5; $i++) {
            $userId    = $customerIds[array_rand($customerIds)];
            $createdAt = Carbon::now()->subDays(rand(1, 30));
            $price     = (float) $pricingTier->price;

            $order = Order::create([
                'user_id'             => $userId,
                'order_reference'     => $this->orderRef(),
                'order_type'          => getConstant('BILLING_ONETIME'),
                'status'              => 1, // COMPLETED
                'discount_amount'     => 0,
                'tax_amount'          => 0,
                'tax_rate'            => 0,
                'subtotal'            => $price,
                'total'               => $price,
                'currency'            => 'USD',
                'payment_method'      => $paymentMethods[array_rand($paymentMethods)],
                'transaction_id'      => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'customer_ip_address' => '10.0.' . rand(1, 254) . '.' . rand(1, 254),
                'support_expires_at'  => $createdAt->copy()->addYears(1), // 1 Year support policy
                'created_at'          => $createdAt,
                'updated_at'          => $createdAt,
            ]);

            $order->items()->create([
                'purchasable_type' => PricingTier::class,
                'purchasable_id'   => $pricingTier->id,
                'name'             => $product->name . ' — ' . $plan->name,
                'price'            => $price,
                'quantity'         => 1,
            ]);

            $this->createBillingInfo($order, $userId);

            // Lifetime License
            License::create([
                'license_key'     => $this->licenseGenerator->generate($userId, $order->id),
                'user_id'         => $userId,
                'order_id'        => $order->id,
                'product_name'    => $product->name . ' — ' . $plan->name,
                'expiry_date'     => null, // Lifetime
                'allowed_domains' => json_encode(['example.com']),
                'is_revoked'      => false,
            ]);
        }
    }

    // -------------------------------------------------------------------------
    // 4. Design Starter Bundle — demonstrates the Bundle Products feature.
    //    Each order grants access to both included products (Cloud Design Assets
    //    + Simple Ebook Download) which appear as a grouped bundle card on the
    //    customer's My Downloads page.
    // -------------------------------------------------------------------------
    private function seedBundleOrders(array $customerIds): void
    {
        $product = Product::where('name', 'Developer Toolkit Bundle')->first();
        if (!$product) return;

        $plan        = $product->plans()->first();
        $pricingTier = $plan?->pricingTiers()->first();
        if (!$pricingTier) return;

        $paymentMethods = ['stripe', 'paypal'];

        for ($i = 0; $i < 5; $i++) {
            $userId    = $customerIds[array_rand($customerIds)];
            $createdAt = Carbon::now()->subDays(rand(1, 20));
            $price     = (float) $pricingTier->price;

            $order = Order::create([
                'user_id'             => $userId,
                'order_reference'     => $this->orderRef(),
                'order_type'          => getConstant('BILLING_ONETIME'),
                'status'              => 1, // COMPLETED
                'discount_amount'     => 0,
                'tax_amount'          => 0,
                'tax_rate'            => 0,
                'subtotal'            => $price,
                'total'               => $price,
                'currency'            => 'USD',
                'payment_method'      => $paymentMethods[array_rand($paymentMethods)],
                'transaction_id'      => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'customer_ip_address' => '192.168.' . rand(1, 254) . '.' . rand(1, 254),
                'created_at'          => $createdAt,
                'updated_at'          => $createdAt,
            ]);

            $order->items()->create([
                'purchasable_type'     => PricingTier::class,
                'purchasable_id'       => $pricingTier->id,
                'name'                 => $product->name . ' — ' . $plan->name,
                'price'                => $price,
                'quantity'             => 1,
                'daily_download_limit' => $plan->daily_download_limit, // null = unlimited
            ]);

            $this->createBillingInfo($order, $userId);
        }
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------
    private function orderRef(): string
    {
        do {
            $ref = 'RIX-' . Str::upper(Str::random(10));
        } while (Order::where('order_reference', $ref)->exists());

        return $ref;
    }

    private function createBillingInfo(Order $order, int $userId): void
    {
        $billingAddress = \App\Models\BillingAddress::where('user_id', $userId)->first();

        $order->billingInfo()->create([
            'first_name'   => $billingAddress?->first_name ?? 'Demo',
            'last_name'    => $billingAddress?->last_name ?? 'User',
            'address'      => $billingAddress?->address ?? '123 Demo Street',
            'city'         => $billingAddress?->city ?? 'Demo City',
            'state_id'     => $billingAddress?->state_id,
            'zip'          => $billingAddress?->zip ?? '00000',
            'country_id'   => $billingAddress?->country_id ?? 166,
            'email'        => User::find($userId)?->email ?? 'demo@example.com',
        ]);
    }
}
