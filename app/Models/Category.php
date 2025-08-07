<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="Category",
 *     type="object",
 *     title="Category",
 *     required={"id", "name", "slug"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Điện thoại"),
 *     @OA\Property(property="slug", type="string", example="dien-thoai"),
 *     @OA\Property(property="parent_id", type="integer", nullable=true, example=null),
 *     @OA\Property(property="description", type="string", example="Danh mục các sản phẩm điện thoại"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-07-01T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-07-15T14:30:00Z")
 * )
 */

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'parent_id', 'description'];

    // Quan hệ bảng con con thể có nhiều danh mục con
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Quan hệ với danh mục cha (nếu có)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Quan hệ với sản phẩm
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
