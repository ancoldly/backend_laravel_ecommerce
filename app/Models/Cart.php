<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="Cart",
 *     type="object",
 *     title="Cart",
 *     required={"id", "user_id"},
 *     @OA\Property(property="id", type="integer", example=10),
 *     @OA\Property(property="user_id", type="integer", example=3),
 *     @OA\Property(
 *         property="cartItems",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/CartItem")
 *     )
 * )
 */

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    // Quan hệ với user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Các sản phẩm trong giỏ hàng
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}