<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * @OA\SecurityScheme(
 *     type="http",
 *     description="Sử dụng token Bearer từ đăng nhập.",
 *     name="Authorization",
 *     in="header",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     securityScheme="bearerAuth"
 * )
 */
class AuthController extends Controller
{
    const DEFAULT_ROLE = 'user';

    /**
     * @OA\Post(
     *     path="/api/register",
     *     summary="Đăng ký người dùng mới (Done)",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","email","password","password_confirmation"},
     *             @OA\Property(property="name", type="string", example="Nguyen Hong An"),
     *             @OA\Property(property="email", type="string", format="email", example="an@gmail.com"),
     *             @OA\Property(property="password", type="string", format="password", example="111111"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="111111")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Người dùng đã đăng ký thành công."),
     *     @OA\Response(response=422, description="Lỗi xác thực dữ liệu."),
     *     @OA\Response(response=500, description="Lỗi máy chủ.")
     * )
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => self::DEFAULT_ROLE,
            ]);

            $token = $user->createToken('register_token')->plainTextToken;

            DB::commit();

            return response()->json([
                'message' => 'Đăng ký người dùng thành công.',
                'user' => $user,
                'access_token' => $token
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Đăng ký không thành công.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Đăng nhập người dùng (Done)",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="an@gmail.com"),
     *             @OA\Property(property="password", type="string", format="password", example="111111")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Đăng nhập thành công."),
     *     @OA\Response(response=422, description="Lỗi xác thực dữ liệu."),
     *     @OA\Response(response=401, description="Thông tin xác thực không hợp lệ.")
     * )
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Thông tin đăng nhập không hợp lệ.'],
            ]);
        }

        $token = $user->createToken('login_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'user' => $user,
        ], 200);
    }

    /**
     * @OA\Post(
     *     path="/api/logout",
     *     summary="Đăng xuất người dùng (Done)",
     *     tags={"Auth"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Đăng xuất thành công."),
     *     @OA\Response(response=401, description="Lỗi xác thực."),
     * )
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Đăng xuất thành công.'], 200);
    }
}
