<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *      schema="Discount",
 *      type="object",
 *      title="Discount",
 *      required={"code", "discount_type", "value", "start_date", "end_date"},
 *      @OA\Property(property="id", type="integer", example=1),
 *      @OA\Property(property="code", type="string", example="SUMMER2024"),
 *      @OA\Property(property="description", type="string", example="Summer Sale Discount"),
 *      @OA\Property(property="discount_type", type="string", enum={"percent", "fixed"}, example="percent"),
 *      @OA\Property(property="value", type="number", format="float", example=15.00),
 *      @OA\Property(property="start_date", type="string", format="date", example="2024-06-01"),
 *      @OA\Property(property="end_date", type="string", format="date", example="2024-08-31"),
 *      @OA\Property(property="min_order_amount", type="number", format="float", example=50.00),
 *      @OA\Property(property="max_discount_amount", type="number", format="float", example=20.00),
 *      @OA\Property(property="usage_limit", type="integer", example=100),
 *      @OA\Property(property="used_count", type="integer", example=0),
 *      @OA\Property(property="created_at", type="string", format="date-time", example="2024-05-01T10:00:00Z"),
 *      @OA\Property(property="updated_at", type="string", format="date-time", example="2024-05-15T14:30:00Z")
 * )
 */

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'description', 'discount_type', 'value',
        'start_date', 'end_date', 'min_order_amount', 'max_discount_amount',
        'usage_limit', 'used_count'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Quan hệ với đơn hàng
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
