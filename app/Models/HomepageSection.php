<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = [
        'slug',
        'label',
        'icon',
        'is_visible',
        'sort_order',
        'config',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'config'     => 'array',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
