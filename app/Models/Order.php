<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Plank\Mediable\Mediable;

class Order extends Model
{
    use Mediable;

    protected $guarded = ['id'];

    protected $appends = ['setup_fee', 'payment_method_label'];

    protected $casts = [
        'status' => 'integer',
        'order_type' => 'string',
        'support_expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($order) {
            do {
                $order_reference = 'RIX-' . Str::upper(Str::random(10));
            } while (self::where('order_reference', $order_reference)->exists());

            $order->order_reference = $order_reference;
        });
    }

    /**
     * Check if the order can transition to the new status.
     *
     * @param int $newStatus
     * @return bool
     */
    public function canTransitionTo(int $newStatus): bool
    {
        /**
         * pending: A pending order can be moved to completed (once payment is confirmed) or cancelled (if the user cancels the order or if there was an issue).
         * completed: A completed order can be moved to refunded (if the user requests a refund) or cancelled (if there was an error or issue after completion).
         * cancelled: Once an order is cancelled, it can only be moved to refunded.
         * refunded: A refunded order has no further status transitions; it is essentially the end of the lifecycle.
         * failed: A failed order can either be reverted to pending (if the payment gateway allows retries) or cancelled.
         * processing: An order that is being processed can move to completed (successful payment), failed (if payment fails), or cancelled.
         * expired: If an order expires (e.g., after a timeout period), it can only be cancelled.
         * on_hold: If an order is on hold, it can either be moved to completed or cancelled, depending on the situation (e.g., waiting for payment or approval).
         */
        // Ensure both statuses are integers
        $currentStatus = $this->status;

        // Ignore if the new status is the same as the current status
        if ($currentStatus === $newStatus) {
            return true; // No transition needed, but it's technically valid
        }

        // Define valid transitions
        $validTransitions = [
            getConstant('ORDER_STATUS_PENDING') => [
                getConstant('ORDER_STATUS_PROCESSING'),
                getConstant('ORDER_STATUS_COMPLETED'),
                getConstant('ORDER_STATUS_CANCELLED'),
                getConstant('ORDER_STATUS_FAILED')
            ],
            getConstant('ORDER_STATUS_PROCESSING') => [
                getConstant('ORDER_STATUS_COMPLETED'),
                getConstant('ORDER_STATUS_FAILED'),
                getConstant('ORDER_STATUS_CANCELLED')
            ],
            getConstant('ORDER_STATUS_COMPLETED') => [
                getConstant('ORDER_STATUS_REFUNDED')
            ],
            getConstant('ORDER_STATUS_CANCELLED') => [
                getConstant('ORDER_STATUS_REFUNDED')
            ],
            getConstant('ORDER_STATUS_FAILED') => [
                getConstant('ORDER_STATUS_PENDING'),
                getConstant('ORDER_STATUS_CANCELLED')
            ],
            getConstant('ORDER_STATUS_EXPIRED') => [
                getConstant('ORDER_STATUS_CANCELLED')
            ],
            getConstant('ORDER_STATUS_ON_HOLD') => [
                getConstant('ORDER_STATUS_COMPLETED'),
                getConstant('ORDER_STATUS_CANCELLED')
            ],
        ];

        // Check if the current status exists in the transition rules
        if (!array_key_exists($currentStatus, $validTransitions)) {
            return false; // Invalid current status
        }

        // Check if the new status is a valid transition
        return in_array($newStatus, $validTransitions[$currentStatus], true);
    }

    public function billingInfo(): HasOne
    {
        return $this->hasOne(BillingInfo::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)
            ->whereNotNull('purchasable_type')
            ->where('name', 'not like', '%setup fee%');
    }

    /**
     * Get main product items (excluding addons).
     * Used for clean template access without business logic.
     */
    public function getMainItemsAttribute()
    {
        return $this->items->filter(fn($item) => $item->purchasable_type !== Addon::class);
    }

    /**
     * Get addon items only.
     * Used for clean template access without business logic.
     */
    public function getAddonItemsAttribute()
    {
        return $this->items->filter(fn($item) => $item->purchasable_type === Addon::class);
    }

    public function itemPurchased()
    {
        return $this->hasMany(OrderItem::class)
            ->whereNotNull('purchasable_type')
            ->where('name', 'not like', '%setup fee%')
            ->where('purchasable_type', '!=', Addon::class);
    }

    public function setupFeeItems(): HasMany
    {
        return $this->hasMany(OrderItem::class)
            ->where('name', 'like', '%setup fee%');
    }

    protected function setupFee(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->setupFeeItems->sum('price') ?? 0,
        );
    }

    // items with purchasable_type = PricingTier whose plan has billing_type = BILLING_SUBSCRIPTION
    public function subscriptionItem()
    {
        return $this->items()
            ->where('purchasable_type', PricingTier::class)
            ->whereHas('purchasable.plan', function ($query) {
                $query->where('billing_type', getConstant('BILLING_SUBSCRIPTION'));
            })
            ->first();
    }

    // get purchasable type addons
    public function addonsItems()
    {
        return $this->items()->whereHas('purchasable', function ($query) {
            $query->where('purchasable_type', Addon::class);
        })->get();
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function addons()
    {
        return $this->belongsToMany(Addon::class, 'order_addons')
            ->withPivot('quantity', 'price', 'addon_name')
            ->withTimestamps();
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function licenses()
    {
        return $this->hasMany(License::class);
    }

    public function getEncryptedIdAttribute()
    {
        return encryptId($this->id);
    }

    protected function paymentMethodLabel(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->attributes['payment_method'] ?? null) === 'offline_payments'
                ? $this->offline_payment_method
                : ($this->attributes['payment_method'] ?? null),
        );
    }
}
