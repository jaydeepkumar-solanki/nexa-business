@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page-heading', 'Edit Customer')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="text-gray-500 transition hover:text-indigo-600">
                Dashboard
            </a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('admin.index') }}" class="text-gray-500 transition hover:text-indigo-600">
                Administration
            </a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('admin.customers.index') }}" class="text-gray-500 transition hover:text-indigo-600">
                Customers
            </a>
            <span class="text-gray-300">/</span>
            <span class="font-medium text-gray-900">Edit Customer</span>
        </div>

        {{-- Page Header --}}
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M12 7a4 4 0 11-8 0 4 4 0 018 0zm8 4a4 4 0 10-3-6.87" />
                </svg>
            </div>

            <div>
                <h1 class="text-xl font-bold tracking-tight text-gray-900">
                    Edit Customer
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Update the customer information below.
                </p>
            </div>
        </div>

        {{-- Customer Form --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="space-y-6">

                @csrf
                @method('PUT')

                {{-- Basic Information --}}
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">
                        Basic Information
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Update the customer's name and contact information.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Customer Name --}}
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Customer Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}"
                            placeholder="Enter customer name" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}"
                            placeholder="customer@example.com" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Phone Number
                        </label>

                        <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                            placeholder="Enter phone number"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Company --}}
                    <div>
                        <label for="company_name" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Company Name
                        </label>

                        <input type="text" id="company_name" name="company_name"
                            value="{{ old('company_name', $customer->company_name) }}" placeholder="Enter company name"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('company_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Address Information --}}
                <div class="border-t border-gray-200 pt-6">
                    <h2 class="text-sm font-semibold text-gray-900">
                        Address Information
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Update the customer's address and location details.
                    </p>
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Address
                    </label>

                    <textarea id="address" name="address" rows="3" placeholder="Enter complete address"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('address', $customer->address) }}</textarea>

                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- City --}}
                    <div>
                        <label for="city" class="mb-1.5 block text-sm font-medium text-gray-700">
                            City
                        </label>

                        <input type="text" id="city" name="city" value="{{ old('city', $customer->city) }}"
                            placeholder="Enter city"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- State --}}
                    <div>
                        <label for="state" class="mb-1.5 block text-sm font-medium text-gray-700">
                            State
                        </label>

                        <input type="text" id="state" name="state" value="{{ old('state', $customer->state) }}"
                            placeholder="Enter state"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('state')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Country --}}
                    <div>
                        <label for="country" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Country
                        </label>

                        <input type="text" id="country" name="country"
                            value="{{ old('country', $customer->country) }}" placeholder="Enter country"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('country')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Postal Code --}}
                    <div>
                        <label for="postal_code" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Postal Code
                        </label>

                        <input type="text" id="postal_code" name="postal_code"
                            value="{{ old('postal_code', $customer->postal_code) }}" placeholder="Enter postal code"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('postal_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Customer Status --}}
                <div class="border-t border-gray-200 pt-6">
                    <h2 class="text-sm font-semibold text-gray-900">
                        Customer Status
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Update the customer's account status.
                    </p>
                </div>

                <div class="max-w-md">
                    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Status <span class="text-red-500">*</span>
                    </label>

                    <select id="status" name="status" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="active" @selected(old('status', $customer->status) === 'active')>
                            Active
                        </option>

                        <option value="inactive" @selected(old('status', $customer->status) === 'inactive')>
                            Inactive
                        </option>

                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Form Actions --}}
                <div
                    class="flex flex-col-reverse items-stretch justify-end gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center">

                    <a href="{{ route('admin.customers.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Update Customer
                    </button>

                </div>

            </form>

        </div>

    </div>
@endsection
