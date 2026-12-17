@extends('layouts.app')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')

@section('content')

    <div class="mx-auto max-w-4xl space-y-6">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-indigo-600">
                Dashboard
            </a>

            <span class="text-gray-300">/</span>

            <a href="{{ route('admin.index') }}" class="text-gray-500 hover:text-indigo-600">
                Administration
            </a>

            <span class="text-gray-300">/</span>

            <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-indigo-600">
                Users
            </a>

            <span class="text-gray-300">/</span>

            <span class="font-medium text-gray-900">Edit User</span>
        </div>

        <!-- Page Header -->
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.862 4.487l1.687-1.687a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 7.125L16.875 4.5M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
            </div>

            <div>
                <h1 class="text-xl font-bold tracking-tight text-gray-900">
                    Edit User
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Update user information and access role.
                </p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-6 py-4">
                <h2 class="text-sm font-semibold text-gray-900">
                    User Information
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Update the account details below.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5 p-6">

                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Full Name
                    </label>

                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Email Address
                    </label>

                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Assigned Role
                    </label>

                    <select id="role" name="role" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="staff" @selected(old('role', $user->role) === 'staff')>
                            Staff
                        </option>

                        <option value="admin" @selected(old('role', $user->role) === 'admin')>
                            Admin
                        </option>
                    </select>

                    @error('role')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-xs text-gray-500">
                        Choose the access level for this account.
                    </p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
