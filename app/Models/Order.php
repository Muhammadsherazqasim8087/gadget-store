<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'company',
        'address',
        'city',
        'country',
        'zip',
        'phone',
        'email',
        'order_notes',
        'total_price',
        'payment_method',
        'status',
        'payment_status',
    ];

    // User ke sath Relationship (Order kis user ka hai)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // OrderItems ke sath Relationship (Ek order ke multiple items)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
