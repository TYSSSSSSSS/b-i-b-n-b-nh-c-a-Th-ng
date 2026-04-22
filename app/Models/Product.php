<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'image', 'price', 
        'discount_price', 'description', 'details', 
        'is_new', 'is_featured', 'is_sale', 'stock',
        'vehicle_type', 'brand_slug', 'viscosity'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
