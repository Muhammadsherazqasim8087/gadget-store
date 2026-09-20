<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'old_price',
        'image',
        'description',
        'badge_type',
        'is_featured',
        'is_top_selling',
        'is_new_arrival',
        'status',
    ];

    // Category ke sath Relation
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class , 'product_id');
    }
}
