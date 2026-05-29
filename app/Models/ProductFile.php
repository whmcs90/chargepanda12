<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Plank\Mediable\Mediable;

class ProductFile extends Model
{
    use HasFactory, Mediable;

    protected $guarded = ['id'];

    protected $casts = [
        'released_at' => 'date',
        'is_global' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            if ($model->hasMedia('product_files')) {
                $model->getMedia('product_files')->each(function ($item) {
                    $item->delete();
                });
            }

            // Detach from plans
            $model->plans()->detach();
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'plan_product_file')
            ->withPivot('access_level')
            ->withTimestamps();
    }
}
