<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     title="Product",
 *     required={"id", "name", "slug", "category_id", "price", "quantity", "status"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="category_id", type="integer", example=2),
 *     @OA\Property(property="name", type="string", example="iPhone 15 Pro"),
 *     @OA\Property(property="slug", type="string", example="iphone-15-pro"),
 *     @OA\Property(property="description", type="string", example="Sản phẩm điện thoại cao cấp của Apple"),
 *     @OA\Property(property="price", type="number", format="float", example=29999000),
 *     @OA\Property(property="quantity", type="integer", example=50),
 *     @OA\Property(property="image", type="string", example="https://example.com/images/iphone-15-pro.jpg"),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-07-01T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-07-15T14:30:00Z")
 * )
 */

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'quantity', 'image', 'status'
    ];

    // Quan hệ với danh mục
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Ảnh chi tiết sản phẩm
    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Các đánh giá
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Chi tiết đơn hàng
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Danh sách yêu thích
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}