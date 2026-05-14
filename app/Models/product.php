<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'manufacturer_id',
        'brand_id',
        'name',
        'price',
        'stock',
        'description'
    ];

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
