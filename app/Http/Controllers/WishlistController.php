<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;

class WishlistController extends Controller
{
    /**
     * @OA\Get(
     *    path="/api/wishlist",
     *    summary="Lấy danh sách sản phẩm yêu thích (Done)",
     *    tags={"Wishlist"},
     *    security={{"sanctum": {}}},
     *    @OA\Response(
     *       response=200,
     *       description="Danh sách sản phẩm yêu thích.",
     *       @OA\JsonContent(
     *           type="array",
     *           @OA\Items(
     *               @OA\Property(property="id", type="integer"),
     *               @OA\Property(property="product", ref="#/components/schemas/Product"),
     *               @OA\Property(property="created_at", type="string", format="date-time"),
     *               @OA\Property(property="updated_at", type="string", format="date-time")
     *           )
     *       )
     *   )
     * )
     */
    public function getWishlistItems(Request $request)
    {
        $userId = $request->user()->id;

        $wishlistItems = Wishlist::with('product')
            ->where('user_id', $userId)
            ->get();

        return response()->json(['wishlist' => $wishlistItems], 200);
    }

    /**
     * @OA\Post(
     *    path="/api/wishlist/add",
     *    summary="Thêm sản phẩm vào danh sách yêu thích (Done)",
     *    tags={"Wishlist"},
     *    security={{"sanctum": {}}},
     *    @OA\RequestBody(
     *       required=true,
     *       @OA\JsonContent(
     *           required={"product_id"},
     *           @OA\Property(property="product_id", type="integer")
     *       )
     *   ),
     *   @OA\Response(response=201, description="Thêm sản phẩm vào danh sách yêu thích thành công."),
     *   @OA\Response(response=400, description="Dữ liệu không hợp lệ."),
     *   @OA\Response(response=409, description="Sản phẩm đã có trong danh sách yêu thích.")
     * )
     */
    public function addToWishlist(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $productId = $request->product_id;

        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Sản phẩm đã có trong danh sách yêu thích.'], 409);
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $productId
        ]);

        return response()->json(['message' => 'Thêm sản phẩm vào danh sách yêu thích thành công.'], 201);
    }

    /**
     * @OA\Delete(
     *    path="/api/wishlist/delete/{id}",
     *    summary="Xóa sản phẩm khỏi danh sách yêu thích (Done)",
     *    tags={"Wishlist"},
     *    security={{"sanctum": {}}},
     *    @OA\Parameter(
     *       name="id",
     *       in="path",
     *       required=true,
     *       description="Product ID",
     *       @OA\Schema(type="integer")
     *    ),
     *    @OA\Response(response=200, description="Xóa sản phẩm khỏi danh sách yêu thích thành công."),
     *    @OA\Response(response=404, description="Không tìm thấy sản phẩm trong danh sách yêu thích.")
     * )
     */
    public function deleteFromWishlist(Request $request, $id)
    {
        $userId = $request->user()->id;

        $wishlistItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $id)
            ->first();

        if (!$wishlistItem) {
            return response()->json(['message' => 'Sản phẩm không có trong danh sách yêu thích.'], 404);
        }

        $wishlistItem->delete();

        return response()->json(['message' => 'Đã xoá sản phẩm khỏi danh sách yêu thích.'], 200);
    }
}
