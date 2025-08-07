<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Discount;

class DiscountController extends Controller
{
    /**
     * @OA\Get(
     *    path="/api/discounts",
     *    summary="Lấy danh sách mã giảm giá (Done)",
     *    tags={"Discount"},
     *    @OA\Response(
     *       response=200,
     *       description="Danh sách mã giảm giá.",
     *       @OA\JsonContent(
     *           type="array",
     *           @OA\Items(ref="#/components/schemas/Discount")
     *       )
     *   )
     * )
     */
    public function index()
    {
        $discounts = Discount::all();

        return response()->json($discounts, 200);
    }

    /**
     * @OA\Get(
     *    path="/api/discounts/{id}",
     *    summary="Lấy thông tin mã giảm giá theo ID (Done)",
     *    tags={"Discount"},
     *    @OA\Parameter(
     *       name="id",
     *       description="Discount ID",
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="integer")
     *    ),
     *    @OA\Response(response=200, description="Mã giảm giá tìm thấy.", @OA\JsonContent(ref="#/components/schemas/Discount")),
     *    @OA\Response(response=404, description="Mã giảm giá không tìm thấy.")
     * )
     */
    public function show($id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json(['message' => 'Mã giảm giá không tìm thấy.'], 404);
        }

        return response()->json($discount, 200);
    }

    /**
     * @OA\Post(
     *    path="/api/discounts/add",
     *    summary="Tạo mới mã giảm giá (Done)",
     *    tags={"Discount"},
     *    security={{"sanctum": {}}},
     *    @OA\RequestBody(
     *       required=true,
     *       @OA\JsonContent(ref="#/components/schemas/Discount")
     *    ),
     *    @OA\Response(response=201, description="Mã giảm giá được tạo thành công."),
     *    @OA\Response(response=400, description="Ngày kết thúc phải ở tương lai.")
     * )
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:discounts,code',
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:0',
        ]);

        if (now()->greaterThan($request->end_date)) {
            return response()->json(['message' => 'Ngày kết thúc phải ở tương lai.'], 400);
        }

        $discount = Discount::create([
            'code' => $request->code,
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'value' => $request->value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'min_order_amount' => $request->min_order_amount,
            'max_discount_amount' => $request->max_discount_amount,
            'usage_limit' => $request->usage_limit,
            'used_count' => 0,
        ]);

        return response()->json([
            'message' => 'Mã giảm giá được tạo thành công.',
            'data' => $discount
        ], 201);
    }

    /**
     * @OA\Put(
     *    path="/api/discounts/update/{id}",
     *    summary="Cập nhật mã giảm giá (Done)",
     *    tags={"Discount"},
     *    security={{"sanctum": {}}},
     *    @OA\Parameter(
     *       name="id",
     *       description="Discount ID",
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="integer")
     *    ),
     *    @OA\RequestBody(
     *       required=true,
     *       @OA\JsonContent(ref="#/components/schemas/Discount")
     *    ),
     *    @OA\Response(response=200, description="Mã giảm giá cập nhật thành công.", @OA\JsonContent(ref="#/components/schemas/Discount")),
     *    @OA\Response(response=404, description="Mã giảm giá không tìm thấy."),
     *    @OA\Response(response=400, description="Ngày kết thúc phải ở tương lai.")
     * )
     */
    public function update(Request $request, $id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json(['message' => 'Mã giảm giá không tìm thấy.'], 404);
        }

        $request->validate([
            'code' => 'sometimes|required|string|max:255|unique:discounts,code,' . $id,
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'sometimes|required|in:percentage,fixed',
            'value' => 'sometimes|required|numeric|min:0',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:0',
        ]);

        if (now()->greaterThan($request->end_date)) {
            return response()->json(['message' => 'Ngày kết thúc phải ở tương lai.'], 400);
        }

        $discount->update([
            'code' => $request->code ?? $discount->code,
            'description' => $request->description ?? $discount->description,
            'discount_type' => $request->discount_type ?? $discount->discount_type,
            'value' => $request->value ?? $discount->value,
            'start_date' => $request->start_date ?? $discount->start_date,
            'end_date' => $request->end_date ?? $discount->end_date,
            'min_order_amount' => $request->min_order_amount ?? $discount->min_order_amount,
            'max_discount_amount' => $request->max_discount_amount ?? $discount->max_discount_amount,
            'usage_limit' => $request->usage_limit ?? $discount->usage_limit,
        ]);

        return response()->json([
            'message' => 'Mã giảm giá cập nhật thành công.',
            'data' => $discount
        ], 200);
    }

    /**
     * @OA\Delete(
     *    path="/api/discounts/delete/{id}",
     *    summary="Xóa mã giảm giá (Done)",
     *    tags={"Discount"},
     *    security={{"sanctum": {}}},
     *    @OA\Parameter(
     *       name="id",
     *       description="Discount ID",
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="integer")
     *    ),
     *    @OA\Response(response=200, description="Mã giảm giá đã xóa thành công."),
     *    @OA\Response(response=404, description="Mã giảm giá không tìm thấy.")
     * )
     */
    public function delete($id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json(['message' => 'Mã giảm giá không tìm thấy.'], 404);
        }

        $discount->delete();

        return response()->json(['message' => 'Mã giảm giá đã xóa thành công.'], 200);
    }
}
