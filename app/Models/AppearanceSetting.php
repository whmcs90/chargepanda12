<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppearanceSetting extends Model
{
    protected $fillable = [
        'theme_slug',
        'group',
        'key',
        'type',
        'value',
        'default_value',
        'label',
        'options',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function scopeGlobal($query)
    {
        return $query->whereNull('theme_slug');
    }

    public function scopeForTheme($query, string $slug)
    {
        return $query->where('theme_slug', $slug);
    }

    public function scopeInGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function getResolvedValueAttribute(): mixed
    {
        return $this->value ?? $this->default_value;
    }
}
