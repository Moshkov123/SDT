<?php

namespace App\Http\Controllers;

use App\Http\Resources\BaseResource;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $users = User::with('role')->orderBy('id')->paginate(15);

        return UserResource::collection($users);
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user->load('role'));
    }

    public function update(Request $request, User $user): UserResource
    {
        $validated = $request->validate([
            'surname'    => ['sometimes', 'required', 'string', 'max:255'],
            'name'       => ['sometimes', 'required', 'string', 'max:255'],
            'patronymic' => ['sometimes', 'nullable', 'string', 'max:255'],
            'email'      => [
                'sometimes', 'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['sometimes', 'required', 'string', Rule::in(['admin', 'manager', 'user'])],
        ]);

        if (isset($validated['role'])) {
            $user->role_id = Role::where('name', $validated['role'])->value('id');
            unset($validated['role']);
        }

        $user->update($validated);

        return new UserResource($user->fresh('role'));
    }

    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return BaseResource::message('Пользователь удалён.');
    }
}