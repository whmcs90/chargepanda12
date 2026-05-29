<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class License extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'allowed_domains' => 'array',
        'allowed_ips' => 'array',
        'expiry_date' => 'date',
        'is_revoked' => 'boolean',
    ];

    protected function allowedDomains(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? json_decode($value, true) : []
        );
    }

    protected function allowedIps(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? json_decode($value, true) : []
        );
    }

    /**
     * Relationships
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Accessor: Always return subscription's period end if available
     */
    public function getExpiryDateAttribute($value): ?Carbon
    {
        if (
            $this->relationLoaded('order') &&
            $this->order &&
            $this->order->subscription_id &&
            $this->order->relationLoaded('subscription') &&
            $this->order->subscription
        ) {
            return $this->order->subscription->current_period_end;
        }

        return $value ? Carbon::parse($value) : null;
    }

    /**
     * Whether the license has expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date !== null && now()->gt($this->expiry_date);
    }

    /**
     * Whether the license is lifetime (never expires)
     */
    public function isLifetime(): bool
    {
        return is_null($this->expiry_date);
    }
}
