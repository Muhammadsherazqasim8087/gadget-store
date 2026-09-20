<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'purchase_price',
    ];

    // Order ke sath Relationship (BelongsTo)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Product ke sath Relationship (BelongsTo)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
