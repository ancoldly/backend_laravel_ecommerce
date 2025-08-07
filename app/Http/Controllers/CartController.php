<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/cart",
     *     summary="Lấy danh sách sản phẩm trong giỏ hàng (Done)",
     *     tags={"Cart"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Danh sách sản phẩm trong giỏ hàng.",
     *         @OA\JsonContent(type="object",
     *             @OA\Property(property="cart", ref="#/components/schemas/Cart")
     *         )
     *     )
     * )
     */
    public function getCartItems(Request $request)
    {
        $userId = $request->user()->id;
        $cart = Cart::with('cartItems.product')->where('user_id', $userId)->first();

        if (!$cart) {
            return response()->json(['message' => 'Giỏ hàng trống.','cartItems' => []], 200);
        }

        return response()->json(['cart' => $cart], 200);
    }

    /**
     * @OA\Post(
     *     path="/api/cart/add",
     *     summary="Thêm sản phẩm vào giỏ hàng (Done)",
     *     tags={"Cart"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"product_id", "quantity"},
     *             @OA\Property(property="product_id", type="integer"),
     *             @OA\Property(property="quantity", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Sản phẩm đã được thêm vào giỏ hàng."),
     *     @OA\Response(response=400, description="Số lượng bạn chọn vượt quá tồn kho hiện có."),
     *     @OA\Response(response=500, description="Thêm sản phẩm vào giỏ hàng thất bại.")
     * )
     */
    public function addToCart(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $stock = $product->quantity;

        DB::beginTransaction();

        try {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $cartItem = $cart->cartItems()->where('product_id', $request->product_id)->first();
            $currentQtyInCart = $cartItem ? $cartItem->quantity : 0;
            $requestedQty = $currentQtyInCart + $request->quantity;

            if ($requestedQty > $stock) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Số lượng bạn chọn vượt quá tồn kho hiện có.',
                    'available_stock' => $stock,
                ], 400);
            }

            if ($cartItem) {
                $cartItem->quantity = $requestedQty;
                $cartItem->save();
            } else {
                $cart->cartItems()->create([
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                    'price_at_time' => $product->price,
                ]);
            }

            DB::commit();

            $cart->load('cartItems.product');

            return response()->json(['message' => 'Sản phẩm đã được thêm vào giỏ hàng.', 'cart' => $cart], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Thêm sản phẩm vào giỏ hàng thất bại.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/cart/update/{id}",
     *     summary="Cập nhật số lượng sản phẩm trong giỏ hàng (Done)",
     *     tags={"Cart"},
     *     security={{"sanctum": {}}},
     *
     *     @OA\Parameter(name="id", description="CartItem ID", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"quantity"},
     *             @OA\Property(property="quantity", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Giỏ hàng đã được cập nhật."),
     *     @OA\Response(response=404, description="Giỏ hàng không tìm thấy."),
     *     @OA\Response(response=403, description="Lỗi xác thực."),
     *     @OA\Response(response=400, description="Số lượng bạn cập nhật vượt quá tồn kho hiện có."),
     *     @OA\Response(response=500, description="Cập nhật giỏ hàng thất bại.")
     * )
     */
    public function updateCartItem(Request $request, $id)
    {
        $user = $request->user();

        $cartItem = CartItem::with('cart')->find($id);
        if (!$cartItem) {
            return response()->json(['message' => 'Giỏ hàng không tìm thấy.'], 404);
        }

        if ($cartItem->cart->user_id !== $user->id) {
            return response()->json(['message' => 'Lỗi xác thực.'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $cartItem->product;
        $stock = $product->quantity;

        if ($request->quantity > $stock) {
            return response()->json([
                'message' => 'Số lượng bạn cập nhật vượt quá tồn kho hiện có.',
                'available_stock' => $stock,
            ], 400);
        }

        DB::beginTransaction();

        try {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            DB::commit();

            $cartItem->load('product');

            return response()->json(['message' => 'Giỏ hàng đã được cập nhật.', 'cartItem' => $cartItem]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Cập nhật giỏ hàng thất bại.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Delete(
     *    path="/api/cart/delete/{id}",
     *    summary="Xóa sản phẩm khỏi giỏ hàng (Done)",
     *    tags={"Cart"},
     *    security={{"sanctum": {}}},
     *    @OA\Parameter(name="id", description="CartItem ID", in="path", required=true, @OA\Schema(type="integer")),
     *    @OA\Response(response=200, description="Sản phẩm đã được xóa khỏi giỏ hàng."),
     *    @OA\Response(response=404, description="Sản phẩm không tìm thấy."),
     *    @OA\Response(response=403, description="Lỗi xác thực."),
     *    @OA\Response(response=500, description="Xóa sản phẩm khỏi giỏ hàng thất bại.")
     * )
     */
    public function deleteCartItem(Request $request, $id)
    {
        $user = $request->user();

        $cartItem = CartItem::with('cart')->find($id);
        if (!$cartItem) {
            return response()->json(['message' => 'Sản phẩm không tìm thấy.'], 404);
        }

        if ($cartItem->cart->user_id !== $user->id) {
            return response()->json(['message' => 'Lỗi xác thực.'], 403);
        }

        try {
            $cartItem->delete();
            return response()->json(['message' => 'Sản phẩm đã được xóa khỏi giỏ hàng.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Xóa sản phẩm thất bại.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Delete(
     *    path="/api/cart/clear",
     *    summary="Xóa tất cả sản phẩm trong giỏ hàng (Done)",
     *    tags={"Cart"},
     *    security={{"sanctum": {}}},
     *    @OA\Response(response=200, description="Giỏ hàng đã được xóa."),
     *    @OA\Response(response=404, description="Giỏ hàng không tìm thấy."),
     *    @OA\Response(response=403, description="Lỗi xác thực."),
     * )
     */
    public function clearCart(Request $request)
    {
        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json(['message' => 'Giỏ hàng không tìm thấy.'], 404);
        }

        DB::beginTransaction();

        try {
            $cart->cartItems()->delete();
            DB::commit();

            return response()->json(['message' => 'Giỏ hàng đã được xóa.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Xóa giỏ hàng thất bại.', 'error' => $e->getMessage()], 500);
        }
    }
}