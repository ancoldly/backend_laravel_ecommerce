<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/categories",
     *     summary="Lấy danh sách tất cả danh mục (Done)",
     *     tags={"Categories"},
     *     @OA\Response(
     *         response=200,
     *         description="Danh sách các danh mục.",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Category"))
     *     )
     * )
     */
    public function index()
    {
        $categories = Category::all();

        return response()->json($categories);
    }

    /**
     * @OA\Get(
     *     path="/api/categories/{id}",
     *     summary="Lấy thông tin danh mục theo ID (Done)",
     *     tags={"Categories"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Category ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Danh mục tìm thấy.", @OA\JsonContent(ref="#/components/schemas/Category")),
     *     @OA\Response(response=404, description="Không tìm thấy danh mục.")
     * )
     */
    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Không tìm thấy danh mục.'], 404);
        }

        return response()->json($category, 200);
    }

    /**
     * @OA\Post(
     *     path="/api/categories/add",
     *     summary="Tạo mới danh mục (Done)",
     *     tags={"Categories"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Category")
     *     ),
     *     @OA\Response(response=201, description="Danh mục đã được tạo.", @OA\JsonContent(ref="#/components/schemas/Category")),
     *     @OA\Response(response=400, description="Dữ liệu đầu vào không hợp lệ.")
     * )
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Danh mục đã được tạo thành công.',
            'data' => $category
        ], 201);
    }

    /**
     * @OA\Put(
     *     path="/api/categories/update/{id}",
     *     summary="Cập nhật danh mục (Done)",
     *     tags={"Categories"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Category ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Category")
     *     ),
     *     @OA\Response(response=200, description="Danh mục đã được cập nhật.", @OA\JsonContent(ref="#/components/schemas/Category")),
     *     @OA\Response(response=404, description="Không tìm thấy danh mục.")
     * )
     */
    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Không tìm thấy danh mục.'], 404);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $id,
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name ?? $category->name,
            'slug' => Str::slug($request->name ?? $category->name),
            'parent_id' => $request->parent_id,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Danh mục đã được cập nhật thành công.',
            'data' => $category
        ], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/categories/delete/{id}",
     *     summary="Xóa danh mục (Done)",
     *     tags={"Categories"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Category ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="Danh mục đã được xóa."),
     *     @OA\Response(response=404, description="Không tìm thấy danh mục."),
     *     @OA\Response(response=400, description="Không thể xóa danh mục có danh mục con.")
     * )
     */
    public function delete($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Không tìm thấy danh mục.'], 404);
        }

        if ($category->children()->count() > 0) {
            return response()->json(['message' => 'Không thể xóa danh mục có danh mục con.'], 400);
        }

        $category->delete();

        return response()->json(['message' => 'Danh mục đã được xóa thành công.'], 204);
    }
}
