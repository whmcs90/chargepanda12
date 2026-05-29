<?php

use App\Models\Order;
use App\Models\PricingTier;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('support_expires_at')->nullable()->after('created_at');
            $table->index('support_expires_at');
        });

        // Backfill existing orders with support expiry dates
        Order::query()->with(['items.purchasable.plan.product.supportPolicy'])
            ->chunkById(100, function ($orders) {
                /** @var Order $order */
                foreach ($orders as $order) {
                    $expiry = $this->calculateSupportExpiry($order);
                    if ($expiry) {
                        $order->forceFill(['support_expires_at' => $expiry])->saveQuietly();
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['support_expires_at']);
            $table->dropColumn('support_expires_at');
        });
    }

    /**
     * Calculate support expiry date for an order based on support policy.
     */
    protected function calculateSupportExpiry(Order $order): ?Carbon
    {
        $item = $order->items->firstWhere('purchasable_type', PricingTier::class);

        if (!$item || !$item->purchasable) {
            return null;
        }

        $tier = $item->purchasable;
        $plan = $tier->plan;
        $product = $plan?->product;
        $supportPolicy = $product?->supportPolicy;

        if (!$supportPolicy || !$supportPolicy->enabled) {
            return null;
        }

        // Skip subscriptions - they don't have expiry dates
        // Check the plan's billing_type instead of tier's billing_cycle
        if ($plan && $plan->billing_type !== getConstant('BILLING_ONETIME')) {
            return null;
        }

        $duration = (int) $supportPolicy->support_duration;

        if ($duration <= 0) {
            return null;
        }

        $base = $order->created_at instanceof Carbon
            ? $order->created_at->copy()
            : Carbon::parse($order->created_at);

        return match ((int) $supportPolicy->support_duration_unit) {
            1 => $base->addDays($duration),
            2 => $base->addWeeks($duration),
            3 => $base->addMonths($duration),
            4 => $base->addYears($duration),
            default => null,
        };
    }
};
