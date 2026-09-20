<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Product;

class Cart extends Model
{
    protected $table = 'carts';
    protected $fillable = [
        'product_id',
        'user_id',
        'quantity',
    ];
    public function product()
    {
      return $this->belongsTo(Product::class , 'product_id');
    }
}
