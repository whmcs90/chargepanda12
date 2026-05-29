<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMeta extends Model {

    protected $fillable = [
        'key',
        'value'
    ];

    protected $table = 'product_meta';

    public $timestamps = false;

    public function product() {

        return $this->belongsTo(Product::class);
    }

    public function getValueAttribute(){

        if (is_serialized($this->attributes['value'])) {
            return unserialize($this->attributes['value']);
        }

        return $this->attributes['value'];
    }

}
