<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('manage', User::class);
        $query = User::with('roles')->when($request->filled('search'), fn ($q) => $q->where(fn ($inner) => $inner
            ->where('name', 'like', '%'.$request->string('search')->limit(100).'%')
            ->orWhere('email', 'like', '%'.$request->string('search')->limit(100).'%')))->latest('id');

        return ApiResponse::paginated(UserResource::collection($query->paginate($this->perPage($request))), 'Users retrieved successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('manage', User::class);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', 'in:admin,editor'],
        ]);
        $user = User::create(['name' => $validated['name'], 'email' => $validated['email'], 'password' => $validated['password']]);
        $user->assignRole($validated['role']);

        return ApiResponse::success(new UserResource($user->load('roles')), 'User created successfully.', 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $this->authorize('manage', User::class);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:admin,editor'],
            'password' => ['nullable', Password::defaults()],
        ]);
        if ($user->is($request->user()) && $validated['role'] !== 'admin') {
            throw ValidationException::withMessages(['role' => ['You cannot remove your own administrator access.']]);
        }
        if ($user->hasRole('admin') && $validated['role'] !== 'admin' && User::role('admin')->count() <= 1) {
            throw ValidationException::withMessages(['role' => ['At least one administrator account must remain.']]);
        }
        $user->update(array_filter(['name' => $validated['name'], 'password' => $validated['password'] ?? null]));
        $user->syncRoles([$validated['role']]);

        return ApiResponse::success(new UserResource($user->load('roles')), 'User updated successfully.');
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->authorize('manage', User::class);
        if ($user->is($request->user())) {
            throw ValidationException::withMessages(['user' => ['You cannot remove your own account.']]);
        }
        if ($user->hasRole('admin') && User::role('admin')->count() <= 1) {
            throw ValidationException::withMessages(['user' => ['At least one administrator account must remain.']]);
        }
        $user->delete();

        return ApiResponse::success(message: 'User deleted successfully.');
    }
}
