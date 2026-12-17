<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:admin,staff'],
        ]);

        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->input('role'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }


    public function store(Request $request)
    {
        // Validate submitted data
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create the user
        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Hash the password before saving
        $user->password = Hash::make($validated['password']);

        // Assign Staff role on the server
        $user->forceFill([
            'role' => 'staff',
        ]);

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }


    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', 'in:admin,staff'],
        ]);

        // Prevent an Admin from changing their own role.
        if (
            $user->id === $request->user()->id &&
            $validated['role'] !== $user->role
        ) {
            return back()
                ->withErrors(['role' => 'You cannot change your own role.'])
                ->withInput();
        }

        // Prevent demotion of the last Admin.
        if (
            $user->role === 'admin' &&
            $validated['role'] === 'staff' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withErrors(['role' => 'You cannot remove the last Admin account.'])
                ->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        $user->forceFill([
            'role' => $validated['role'],
        ]);

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }


    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Prevent deleting the currently logged-in Admin.
        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $result = DB::transaction(function () use ($user) {

            // Protect the last remaining Admin account.
            if ($user->role === 'admin') {
                $admins = User::where('role', 'admin')
                    ->lockForUpdate()
                    ->get(['id']);

                if ($admins->count() <= 1) {
                    return 'last_admin';
                }
            }

            $user->delete();

            return 'deleted';
        });

        if ($result === 'last_admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete the last Admin account.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
