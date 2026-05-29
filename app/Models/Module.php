<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'meta'         => 'array',
        'installed_at' => 'datetime',
        'activated_at' => 'datetime',
    ];

    /**
     * Scope to only active modules.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Whether this module is currently active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get all active modules, cached per-request to avoid repeated DB queries.
     */
    public static function getActive(): \Illuminate\Database\Eloquent\Collection
    {
        return once(fn() => static::active()->get());
    }

    /**
     * Activate this module, recording the timestamp.
     */
    public function activate(): void
    {
        $this->update([
            'status'       => 'active',
            'activated_at' => now(),
        ]);
    }

    /**
     * Deactivate this module.
     */
    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
    }
}
