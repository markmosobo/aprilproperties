<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Permission;
use App\Models\UserPermission;
use App\Services\UserPermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display users.
     */
    public function index()
    {
        $users = User::with('role')->get();

        return response()->json([
            'status' => true,
            'users' => $users
        ]);
    }

    public function create()
    {
        //
    }

    /**
     * Create user and generate role-based permissions.
     */
    public function store(
        Request $request,
        UserPermissionService $permissionService
    ) {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:30',
        ]);

        $user = DB::transaction(function () use (
            $validated,
            $permissionService
        ) {
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'role_id' => $validated['role_id'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make('aprilproperties'),
                'status' => 1,
            ]);

            $permissionService->sync($user);

            return $user;
        });

        return response()->json([
            'status' => true,
            'message' => 'User created and permissions assigned successfully!',
            'user' => $user->load('role')
        ], 201);
    }

    public function show(User $user)
    {
        //
    }

    public function edit(User $user)
    {
        //
    }

    /**
     * Update user details.
     *
     * Role changes reset permissions to the new role defaults.
     */
public function update(
    Request $request,
    User $user,
    UserPermissionService $permissionService
) {
    $validated = $request->validate([
        'first_name' => 'sometimes|required|string|max:255',
        'last_name'  => 'sometimes|required|string|max:255',
        'email'      => 'sometimes|required|email|unique:users,email,' . $user->id,
        'phone'      => 'nullable|string|max:30',
        'role_id'    => 'sometimes|required|exists:roles,id',
    ]);

    $roleChanged = isset($validated['role_id'])
        && (int) $validated['role_id'] !== (int) $user->role_id;

    DB::transaction(function () use (
        $user,
        $validated,
        $roleChanged,
        $permissionService
    ) {
        $user->update($validated);

        if ($roleChanged) {
            $user->refresh();

            $permissionService->resetToRoleDefaults($user);
        }
    });

    return response()->json([
        'status'  => true,
        'message' => 'User updated successfully!',
        'user'    => $user->fresh()->load('role'),
    ], 200);
}

    /**
     * Delete user.
     */
    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->user() && $request->user()->id == $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'You cannot delete your own account.'
            ], 403);
        }

        if ($user->role?->slug === 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'System Admin accounts cannot be deleted here.'
            ], 403);
        }

        DB::transaction(function () use ($user) {
            UserPermission::where('user_id', $user->id)->delete();
            $user->delete();
        });

        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully!'
        ], 200);
    }

/**
 * Activate user.
 */
public function activate(Request $request, $id)
{
    $user = User::findOrFail($id);

    $user->status = 1;
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'User activated successfully!',
        'user' => $user->fresh()
    ], 200);
}

/**
 * Deactivate user.
 */
public function deactivate(Request $request, $id)
{
    $user = User::findOrFail($id);

    if ($request->user() && $request->user()->id == $user->id) {
        return response()->json([
            'status' => false,
            'message' => 'You cannot deactivate your own account.'
        ], 403);
    }

    $user->status = 2;
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'User deactivated successfully!',
        'user' => $user->fresh()
    ], 200);
}

    /**
     * Retrieve individual user.
     */
    public function single(Request $request, $id)
    {
        $user = User::with('role')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'success',
            'user' => $user
        ], 200);
    }

    /**
     * Retrieve user's permissions.
     */
    public function userPermissions(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $permissions = UserPermission::where('user_id', $user->id)
            ->with('permission')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'User permissions retrieved successfully.',
            'permissions' => $permissions
        ], 200);
    }

    /**
     * Update user's permissions.
     */
    public function updateUserPermissions(Request $request, $id)
    {
        $validated = $request->validate([
            'permissions' => 'required|array',
            'permissions.*.permission_id' => 'required|integer|distinct|exists:permissions,id',
            'permissions.*.status' => 'required|in:0,1',
        ]);

        $user = User::findOrFail($id);

        if ($user->role?->slug === 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Administrator permissions cannot be restricted.'
            ], 403);
        }

        DB::transaction(function () use ($user, $validated) {

            foreach ($validated['permissions'] as $permission) {

                UserPermission::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'permission_id' => $permission['permission_id'],
                    ],
                    [
                        'status' => (int) $permission['status']
                    ]
                );
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'User permissions updated successfully!'
        ], 200);
    }

    /**
     * Generate missing permissions.
     */
    public function generateUserPermissions(
        Request $request,
        $id,
        UserPermissionService $permissionService
    ) {
        $user = User::findOrFail($id);

        $permissionService->sync($user);

        return response()->json([
            'status' => true,
            'message' => 'Missing permissions generated successfully!'
        ]);
    }
}
