<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * @OA\Info(title="API ECOMMERCE", version="1.0")
 */
class UserController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/users",
     *     summary="Lấy danh sách tất cả người dùng (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Danh sách người dùng",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/User"))
     *     )
     * )
     */
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return response()->json($users);
    }

    /**
     * @OA\Get(
     *     path="/api/users/{id}",
     *     summary="Lấy thông tin người dùng theo ID (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Người dùng tìm thấy", @OA\JsonContent(ref="#/components/schemas/User")),
     *     @OA\Response(response=404, description="Không tìm thấy người dùng")
     * )
     */
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Không tìm thấy người dùng.'], 404);
        }

        return response()->json($user, 200);
    }

    /**
     * @OA\Get(
     *     path="/api/user/profile",
     *     summary="Lấy thông tin người dùng hiện tại (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response=200, description="Thông tin người dùng"),
     *     @OA\Response(response=401, description="Chưa xác thực")
     * )
     */
    public function getProfile(Request $request)
    {
        return response()->json($request->user(), 200);
    }

    /**
     * @OA\Put(
     *     path="/api/user/update",
     *     summary="Cập nhật thông tin người dùng hiện tại (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="avatar", type="string"),
     *             @OA\Property(property="birthday", type="string", format="date"),
     *             @OA\Property(property="gender", type="string", enum={"male","female","other"})
     *         )
     *     ),
     *     @OA\Response(response=200, description="Cập nhật thông tin thành công."),
     *     @OA\Response(response=401, description="Chưa xác thực")
     * )
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'    => 'sometimes|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'avatar'  => 'nullable|string',
            'birthday' => 'nullable|date',
            'gender'  => 'nullable|in:male,female,other',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Cập nhật thông tin người dùng thành công.',
            'user' => $user
        ], 200);
    }

    /**
     * @OA\Put(
     *     path="/api/user/change-password",
     *     summary="Thay đổi mật khẩu người dùng hiện tại (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"old_password","new_password","new_password_confirmation"},
     *             @OA\Property(property="old_password", type="string", format="password"),
     *             @OA\Property(property="new_password", type="string", format="password"),
     *             @OA\Property(property="new_password_confirmation", type="string", format="password")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Đổi mật khẩu thành công."),
     *     @OA\Response(response=400, description="Mật khẩu cũ không đúng."),
     *     @OA\Response(response=401, description="Chưa xác thực")
     * )
     */
    public function changePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'Mật khẩu cũ không đúng.'], 400);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Đổi mật khẩu thành công.'], 200);
    }

    /**
     * @OA\Put(
     *     path="/api/users/update/{id}",
     *     summary="Cập nhật thông tin người dùng theo ID (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="avatar", type="string"),
     *             @OA\Property(property="birthday", type="string", format="date"),
     *             @OA\Property(property="gender", type="string", enum={"male","female","other"}),
     *             @OA\Property(property="role", type="string", enum={"admin","user"})
     *         )
     *     ),
     *     @OA\Response(response=200, description="Cập nhật người dùng thành công."),
     *     @OA\Response(response=404, description="Không tìm thấy người dùng."),
     *     @OA\Response(response=401, description="Chưa xác thực")
     * )
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Không tìm thấy người dùng.'], 404);
        }

        $validated = $request->validate([
            'name'    => 'sometimes|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'avatar'  => 'nullable|string',
            'birthday' => 'nullable|date',
            'gender'  => 'nullable|in:male,female,other',
            'role'    => 'nullable|in:admin,user',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Cập nhật người dùng thành công.',
            'user' => $user
        ], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/users/delete/{id}",
     *     summary="Xóa người dùng theo ID (Done)",
     *     tags={"Users"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Xóa người dùng thành công."),
     *     @OA\Response(response=404, description="Không tìm thấy người dùng."),
     *     @OA\Response(response=401, description="Chưa xác thực")
     * )
     */
    public function delete($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Không tìm thấy người dùng.'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'Xóa người dùng thành công.'], 200);
    }
}
