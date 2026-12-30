<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="User",
 *     required={"id", "name", "email"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Nguyen Hong An"),
 *     @OA\Property(property="email", type="string", example="onlyanwriter1@gmail.com"),
 *     @OA\Property(property="phone", type="string", example="0779503454"),
 *     @OA\Property(property="address", type="string", example="Da Nang City"),
 *     @OA\Property(property="avatar", type="string", example="/image/avatar.jpg"),
 *     @OA\Property(property="birthday", type="string", format="date", example="2004-07-18"),
 *     @OA\Property(property="gender", type="string", example="male"),
 *     @OA\Property(property="role", type="string", example="user"),
 *     @OA\Property(property="email_verified_at", type="string", format="date-time", example="2025-07-28T10:00:00Z"),
 *     @OA\Property(property="remember_token", type="string", example="token_here")
 * )
 */

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'avatar',
        'birthday',
        'gender',
        'role',
        'email_verified_at',
        'remember_token'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthday' => 'date',
    ];

    // Quan hệ với các bảng khác
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}