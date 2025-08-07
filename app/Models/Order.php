<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'discount_id', 'total_amount', 'final_amount',
        'status', 'payment_method', 'payment_status',
        'shipping_address', 'shipping_fee', 'note'
    ];

    // Quan hệ với user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Quan hệ với mã giảm giá
    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    // Các chi tiết đơn hàng
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Thông tin giao hàng
    public function shipping()
    {
        return $this->hasOne(Shipping::class);
    }
}