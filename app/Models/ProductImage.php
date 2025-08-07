<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="ProductImage",
 *     type="object",
 *     title="Product Image",
 *     required={"id", "product_id", "image_url"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="product_id", type="integer", example=1),
 *     @OA\Property(property="image_url", type="string", example="https://example.com/images/iphone-15-pro-detail1.jpg"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-07-02T12:00:00Z")
 * )
 */

class ProductImage extends Model
{
    use HasFactory;

    public $timestamps = false; 

    protected $fillable = ['product_id', 'image_url', 'created_at'];

    // Quan hệ với sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
