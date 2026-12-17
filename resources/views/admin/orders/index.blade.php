@extends('layouts.app')

@section('title', 'Order Management')
@section('page-heading', 'Order Management')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
            <span>/</span>
            <span class="font-medium text-gray-700">Order Management</span>
        </div>

        {{-- Notifications --}}
        @if (session('success'))
            <div id="success-notification"
                class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 transition-opacity duration-500">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div id="error-notification"
                class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 transition-opacity duration-500">
                {{ session('error') }}
            </div>
        @endif

        {{-- Page Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl font-bold tracking-tight text-gray-900">Order Management</h1>
                    <p class="text-sm text-gray-500">
                        Manage customer orders, payments, and order status.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.orders.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Order
            </a>
        </div>

        {{-- Total Orders --}}
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 sm:w-56">
            <p class="text-sm text-gray-500">Matching Orders</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">
                {{ number_format($orders->total()) }}
            </p>
        </div>

        {{-- Search and Filter --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <form action="{{ route('admin.orders.index') }}" method="GET"
                class="flex flex-col gap-4 sm:flex-row sm:items-end">

                <div class="flex-1">
                    <label for="search" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Search Orders
                    </label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Search order number or customer..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div class="w-full sm:w-56">
                    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Order Status
                    </label>
                    <select id="status" name="status"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">All Statuses</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Search
                    </button>

                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('admin.orders.index') }}"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Orders Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="text-base font-semibold text-gray-900">All Orders</h2>
                <p class="mt-1 text-sm text-gray-500">
                    View and manage orders placed by your customers.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] divide-y divide-gray-100">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Order Number
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Customer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Order Date
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Total Amount
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            @php
                                $statusStyles = [
                                    'pending' => 'bg-yellow-50 text-yellow-700',
                                    'processing' => 'bg-blue-50 text-blue-700',
                                    'completed' => 'bg-green-50 text-green-700',
                                    'cancelled' => 'bg-red-50 text-red-700',
                                ];

                                $statusClass = $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-700';

                                $customerInitials = collect(explode(' ', trim($order->customer->name)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                    ->implode('');
                            @endphp

                            <tr class="transition hover:bg-gray-50">

                                {{-- Order Number --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="text-sm font-semibold text-indigo-600">
                                        {{ $order->order_number }}
                                    </span>
                                </td>

                                {{-- Customer --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">
                                            {{ $customerInitials ?: '?' }}
                                        </div>

                                        <div>
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $order->customer->name }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $order->customer->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Order Date --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $order->order_date->format('d M Y') }}
                                </td>

                                {{-- Total Amount --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                    ₹{{ number_format((float) $order->total_amount, 2) }}
                                </td>

                                {{-- Status --}}
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                            View
                                        </a>

                                        @if (!in_array($order->status, ['completed', 'cancelled'], true))
                                            <a href="{{ route('admin.orders.edit', $order) }}"
                                                class="rounded-lg border border-indigo-200 px-3 py-1.5 text-xs font-medium text-indigo-600 transition hover:bg-indigo-50">
                                                Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 13h6m-6 4h6" />
                                        </svg>
                                    </div>

                                    <h3 class="mt-3 text-sm font-semibold text-gray-900">
                                        No orders found
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Create an order or adjust your search filters.
                                    </p>

                                    @if (!request()->filled('search') && !request()->filled('status'))
                                        <a href="{{ route('admin.orders.create') }}"
                                            class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                            Create Your First Order
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($orders->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>

    {{-- Notification Auto Dismiss --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            ['success-notification', 'error-notification'].forEach(function(id) {
                const notification = document.getElementById(id);

                if (notification) {
                    setTimeout(function() {
                        notification.classList.add('opacity-0');

                        setTimeout(function() {
                            notification.remove();
                        }, 500);
                    }, 3000);
                }
            });
        });
    </script>
@endsection
