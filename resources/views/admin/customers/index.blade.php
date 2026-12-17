@extends('layouts.app')

@section('title', 'Customer Management')
@section('page-heading', 'Customer Management')

@section('content')

    <div class="mx-auto max-w-7xl space-y-6">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="text-gray-500 transition hover:text-indigo-600">
                Dashboard
            </a>

            <span class="text-gray-300">/</span>

            <a href="{{ route('admin.index') }}" class="text-gray-500 transition hover:text-indigo-600">
                Administration
            </a>

            <span class="text-gray-300">/</span>

            <span class="font-medium text-gray-900">Customers</span>
        </div>

        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl font-bold tracking-tight text-gray-900">
                        Customer Management
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Manage customer profiles and business relationships.
                    </p>
                </div>

            </div>

            <!-- Header Actions -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                <!-- Total Customers -->
                <div class="rounded-lg border border-gray-200 bg-white px-4 py-3">
                    <p class="text-xs font-medium text-gray-500">
                        Total Customers
                    </p>

                    <p class="mt-1 text-xl font-bold text-gray-900">
                        {{ number_format($customers->total()) }}
                    </p>
                </div>

                <!-- Add Customer Button -->
                <a href="{{ route('admin.customers.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>

                    Add Customer
                </a>

            </div>

        </div>

        <!-- Search and Filters -->
        <form method="GET" action="{{ route('admin.customers.index') }}"
            class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

            <div class="flex flex-col gap-3 md:flex-row md:items-end">

                <!-- Search -->
                <div class="flex-1">
                    <label for="search" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Search customers
                    </label>

                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Search by name, email, phone or company..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <!-- Status Filter -->
                <div class="w-full md:w-48">
                    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Filter by status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">All Statuses</option>

                        <option value="active" @selected(request('status') === 'active')>
                            Active
                        </option>

                        <option value="inactive" @selected(request('status') === 'inactive')>
                            Inactive
                        </option>

                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2">

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Search
                    </button>

                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('admin.customers.index') }}"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Reset
                        </a>
                    @endif

                </div>

            </div>
        </form>

        <!-- Success Message -->
        @if (session('success'))
            <div id="success-message"
                class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 transition-opacity duration-500">
                {{ session('success') }}
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const message = document.getElementById('success-message');

                    if (message) {
                        setTimeout(function() {
                            message.classList.add('opacity-0');

                            setTimeout(function() {
                                message.remove();
                            }, 500);
                        }, 3000);
                    }
                });
            </script>
        @endif

        <!-- Error Message -->
        @if (session('error'))
            <div id="error-message"
                class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 transition-opacity duration-500">
                {{ session('error') }}
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const message = document.getElementById('error-message');

                    if (message) {
                        setTimeout(function() {
                            message.classList.add('opacity-0');

                            setTimeout(function() {
                                message.remove();
                            }, 500);
                        }, 3000);
                    }
                });
            </script>
        @endif

        <!-- Customers Table -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="text-sm font-semibold text-gray-900">
                    All Customers
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    View customer profiles and their business information.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] divide-y divide-gray-100">

                    <thead class="bg-gray-50">
                        <tr>

                            <th
                                class="w-20 px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Sr. No.
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Customer
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Contact Details
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Company
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Joined Date
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Actions
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($customers as $customer)
                            <tr class="transition-colors hover:bg-gray-50">

                                <!-- Serial Number -->
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $customers->firstItem() + $loop->index }}
                                </td>

                                <!-- Customer -->
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-semibold uppercase text-indigo-700">
                                            {{ mb_substr($customer->name, 0, 1) }}
                                        </div>

                                        <span class="text-sm font-medium text-gray-900">
                                            {{ $customer->name }}
                                        </span>

                                    </div>
                                </td>

                                <!-- Contact Details -->
                                <td class="px-6 py-4">

                                    <div class="text-sm text-gray-600">
                                        {{ $customer->email }}
                                    </div>

                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $customer->phone ?: 'No phone provided' }}
                                    </div>

                                </td>

                                <!-- Company -->
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $customer->company_name ?: '—' }}
                                </td>

                                <!-- Status -->
                                <td class="whitespace-nowrap px-6 py-4">

                                    @if ($customer->status === 'active')
                                        <span
                                            class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Inactive
                                        </span>
                                    @endif

                                </td>

                                <!-- Joined Date -->
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $customer->created_at->format('d M Y') }}
                                </td>

                                <!-- Actions -->
                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex items-center gap-2">

                                        <!-- Edit -->
                                        <a href="{{ route('admin.customers.edit', $customer) }}"
                                            class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-14 text-center">

                                    <p class="text-sm font-semibold text-gray-800">
                                        No customers found
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Customers you add will appear here.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Footer and Pagination -->
            <div
                class="flex flex-col justify-between gap-3 border-t border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                @if ($customers->hasPages())
                    {{ $customers->links() }}
                @endif

            </div>

        </div>

    </div>

@endsection
