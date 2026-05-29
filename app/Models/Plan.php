<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Plank\Mediable\Mediable;
use App\Models\PlanEntitlement;

class Plan extends Model
{
    use HasFactory, Mediable;

    protected $guarded = ['id'];

    protected $casts = [
        'is_default'             => 'boolean',
        'billing_type'           => 'integer',
        'is_licensable'          => 'boolean',
        'license_validity'       => 'integer',
        'daily_download_limit'   => 'integer',
        // 'features' intentionally omitted — handled by the Attribute accessor below
    ];

    protected static function booted(): void
    {
        static::deleting(function ($plan) {
            $plan->pricingTiers()->delete();
        });
    }

    protected function features(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? json_decode($value, true) : [],
            set: fn ($value) => json_encode($value ?? []),
        );
    }

    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->pricingTiers()->where('is_default', true)->first()->price
                ?? $this->pricingTiers()->first()->price
                ?? null,
        );
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(PricingTier::class);
    }

    public function addons()
    {
        return $this->belongsToMany(Addon::class, 'addon_plan')->withTimestamps();
    }

    public function productVersions()
    {
        return $this->belongsToMany(ProductFile::class, 'plan_product_versions', 'plan_id', 'product_version_id');
    }

    public function bundleProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'bundle_plan_products')->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Machine-readable plan capabilities registered by modules.
     *
     * Each row is one feature key + value. See PlanEntitlement for value conventions:
     *   NULL = unlimited/on, '15' = numeric cap, 'true'/'false' = boolean flag.
     */
    public function entitlements(): HasMany
    {
        return $this->hasMany(PlanEntitlement::class);
    }
}
