<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\RegisterRequest;
use App\Http\Resources\BaseResource;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     /**
     * POST /api/register
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $role = Role::where('name', 'user')->firstOrFail();

        $user = User::create([
            'surname'    => $request->validated('surname'),
            'name'       => $request->validated('name'),
            'patronymic' => $request->validated('patronymic'),
            'email'      => $request->validated('email'),
            'password'   => $request->validated('password'),
            'role_id'    => $role->id,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'data'    => [
                'user'  => (new UserResource($user->load('role')))->resolve($request),
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * POST /api/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::with('role')->where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'error'   => [
                    'code'    => '401',
                    'message' => 'Неверный email или пароль.',
                ],
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'data'    => [
                'user'  => (new UserResource($user))->resolve($request),
                'token' => $token,
            ],
        ]);
    }

    /**
     * GET /api/me
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user()->load('role'));
    }

    /**
     * POST /api/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return BaseResource::message('Выход выполнен.');
    }
}
