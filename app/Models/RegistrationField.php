<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationField extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_required'         => 'boolean',
        'is_active'           => 'boolean',
        'show_on_registration' => 'boolean',
        'is_user_editable'    => 'boolean',
        'options'             => 'array',
    ];

    public function getOptionsArrayAttribute(): array
    {
        if (empty($this->options)) {
            return [];
        }

        return $this->options;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
