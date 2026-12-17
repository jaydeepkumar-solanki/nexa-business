@extends('layouts.app')

@section('title', 'Create User')
@section('page-heading', 'Create User')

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

            <span class="font-medium text-gray-900">Create User</span>
        </div>

        <!-- Page Header -->
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3M12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5zM4.5 20.25a7.5 7.5 0 0115 0" />
                </svg>
            </div>

            <div>
                <h1 class="text-xl font-bold tracking-tight text-gray-900">
                    Create New User
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Add a new staff member to Nexa Business.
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
                    Enter the account details below.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5 p-6">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Full Name
                    </label>

                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        placeholder="Enter full name" required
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

                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="Enter email address" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <input type="password" id="password" name="password" placeholder="Enter password" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>

                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Confirm password" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <!-- Role -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Assigned Role
                    </label>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-3">
                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                            Staff
                        </span>

                        <p class="mt-1.5 text-xs text-gray-500">
                            New users created here will automatically receive the Staff role.
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Create User
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
