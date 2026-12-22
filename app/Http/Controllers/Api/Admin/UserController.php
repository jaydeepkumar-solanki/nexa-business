<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display all users with search and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:admin,staff'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $users = User::query()
            ->select([
                'id',
                'name',
                'email',
                'role',
                'created_at',
            ])
            ->when(!empty($validated['search']), function ($query) use ($validated) {
                $search = $validated['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(isset($validated['role']), function ($query) use ($validated) {
                $query->where('role', $validated['role']);
            })
            ->latest()
            ->paginate($validated['per_page'] ?? 10);

        return response()->json([
            'message' => 'Users retrieved successfully.',
            'data' => $users->items(),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * Get a single user's details.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'message' => 'User retrieved successfully.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
        ]);
    }

    /**
     * Update a user's role.
     */
    public function updateRole(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,staff'],
        ]);

        // Prevent administrators from changing their own role.
        if ($request->user()->id === $user->id) {
            throw ValidationException::withMessages([
                'role' => 'You cannot change your own role.',
            ]);
        }

        $updatedUser = DB::transaction(function () use ($user, $validated) {
            // Lock administrator records to protect the last admin.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $targetUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newRole = $validated['role'];

            // Prevent demoting the last administrator.
            if (
                $targetUser->role === 'admin'
                && $newRole === 'staff'
                && $admins->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'role' => 'The last administrator cannot be demoted.',
                ]);
            }

            $targetUser->role = $newRole;
            $targetUser->save();

            return $targetUser;
        });

        return response()->json([
            'message' => 'User role updated successfully.',
            'data' => [
                'id' => $updatedUser->id,
                'name' => $updatedUser->name,
                'email' => $updatedUser->email,
                'role' => $updatedUser->role,
            ],
        ]);
    }

    /**
     * Delete a user.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        // Prevent administrators from deleting their own account.
        if ($request->user()->id === $user->id) {
            return response()->json([
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        DB::transaction(function () use ($user) {
            // Lock administrator records before checking the count.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $targetUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Protect the last administrator.
            if (
                $targetUser->role === 'admin'
                && $admins->count() <= 1
            ) {
                abort(422, 'The last administrator cannot be deleted.');
            }

            $targetUser->delete();
        });

        return response()->json([
            'message' => 'User deleted successfully.',
        ]);
    }
}
