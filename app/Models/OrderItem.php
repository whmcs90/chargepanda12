<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $guarded = ['id'];

    public $timestamps = false;

    protected $appends = ['product_image', 'billing_cycle_label', 'purchasable_product'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function pricingTier(): BelongsTo
    {
        return $this->belongsTo(PricingTier::class, 'pricing_tier_id');
    }

    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }

    public function customFields(): HasMany
    {
        return $this->hasMany(OrderCustomField::class);
    }

    /**
     * Get the product associated with this order item.
     * Resolves through the purchasable relationship chain.
     * Returns null gracefully if product/plan has been deleted.
     */
    protected function purchasableProduct(): Attribute
    {
        return Attribute::make(
            get: function (): ?Product {
                try {
                    if ($this->purchasable_type === PricingTier::class) {
                        $purchasable = $this->purchasable;
                        if (!$purchasable) {
                            return null;
                        }
                        return $purchasable->plan?->product;
                    }
                    
                    return $this->product;
                } catch (\Throwable $e) {
                    return null;
                }
            }
        );
    }

    /**
     * Get the product image URL for display.
     * Returns placeholder image if product is deleted or has no image.
     */
    protected function productImage(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                try {
                    $product = $this->purchasable_product;
                    return $product?->getImageUrl() ?? get_placeholder_img();
                } catch (\Throwable $e) {
                    return get_placeholder_img();
                }
            }
        );
    }

    /**
     * Get the billing cycle label (e.g., "Yearly", "Monthly", "One Time").
     * Returns null gracefully if pricing tier has been deleted.
     */
    protected function billingCycleLabel(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                try {
                    if ($this->purchasable_type === PricingTier::class) {
                        return $this->purchasable?->billing_cycle_label;
                    }
                    
                    return null;
                } catch (\Throwable $e) {
                    return null;
                }
            }
        );
    }
}
