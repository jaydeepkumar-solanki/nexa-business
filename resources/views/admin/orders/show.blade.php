@extends('layouts.app')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-yellow-50 text-yellow-700',
            'processing' => 'bg-blue-50 text-blue-700',
            'completed' => 'bg-green-50 text-green-700',
            'cancelled' => 'bg-red-50 text-red-700',
        ];

        $statusClass = $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-700';
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Success Notification --}}
        @if (session('success'))
            <div id="success-notification"
                class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Notification --}}
        @if (session('error'))
            <div id="error-notification" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="text-gray-500 transition hover:text-indigo-600">Dashboard</a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('admin.orders.index') }}" class="text-gray-500 transition hover:text-indigo-600">Orders</a>
            <span class="text-gray-300">/</span>
            <span class="font-medium text-gray-900">Order Details</span>
        </div>

        {{-- Page Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl font-bold tracking-tight text-gray-900">
                        Order Details
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Review order information, customer details, and products.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.orders.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                Back to Orders
            </a>
        </div>

        {{-- Order Overview --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div
                class="flex flex-col justify-between gap-4 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Order Number
                    </p>
                    <h2 class="mt-1 text-lg font-bold text-gray-900">
                        {{ $order->order_number }}
                    </h2>
                </div>

                <div>
                    <span
                        class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-3 sm:p-6">
                <div>
                    <p class="text-xs font-medium text-gray-500">Order Date</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $order->order_date->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500">Created At</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500">Last Updated</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $order->updated_at->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Customer Information --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="text-sm font-semibold text-gray-900">Customer Information</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Details of the customer who placed this order.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                <div>
                    <p class="text-xs font-medium text-gray-500">Customer Name</p>
                    <div class="mt-1 flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-semibold uppercase text-indigo-700">
                            {{ mb_substr($order->customer->name, 0, 1) }}
                        </div>
                        <p class="text-sm font-semibold text-gray-900">
                            {{ $order->customer->name }}
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500">Email Address</p>
                    <p class="mt-1 text-sm font-medium text-gray-900">
                        {{ $order->customer->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500">Phone Number</p>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $order->customer->phone ?: 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500">Company</p>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $order->customer->company_name ?: 'Not provided' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs font-medium text-gray-500">Address</p>
                    <p class="mt-1 text-sm leading-6 text-gray-900">
                        {{ $order->customer->address ?: 'Not provided' }}
                        @if ($order->customer->city)
                            , {{ $order->customer->city }}
                        @endif
                        @if ($order->customer->state)
                            , {{ $order->customer->state }}
                        @endif
                        @if ($order->customer->country)
                            , {{ $order->customer->country }}
                        @endif
                        @if ($order->customer->postal_code)
                            - {{ $order->customer->postal_code }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Ordered Products --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="text-sm font-semibold text-gray-900">Ordered Products</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Products and quantities included in this order.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Product
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                SKU
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Unit Price
                            </th>
                            <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Quantity
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Total
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($order->items as $item)
                            <tr class="transition-colors hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $item->product->name }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $item->product->sku }}
                                </td>

                                <td class="px-5 py-4 text-right text-sm text-gray-700">
                                    ₹{{ number_format((float) $item->unit_price, 2) }}
                                </td>

                                <td class="px-5 py-4 text-center text-sm font-medium text-gray-900">
                                    {{ number_format($item->quantity) }}
                                </td>

                                <td class="px-5 py-4 text-right text-sm font-semibold text-gray-900">
                                    ₹{{ number_format((float) $item->total_price, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <p class="text-sm font-semibold text-gray-800">
                                        No products found
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        No products have been added to this order.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Financial Summary --}}
        <div class="flex justify-end">
            <div class="w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm sm:max-w-md">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-gray-900">Financial Summary</h2>
                </div>

                <div class="space-y-4 p-5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium text-gray-900">
                            ₹{{ number_format((float) $order->subtotal, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-medium text-gray-900">
                            ₹{{ number_format((float) $order->tax_amount, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-medium text-red-600">
                            - ₹{{ number_format((float) $order->discount_amount, 2) }}
                        </span>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-base font-bold text-gray-900">Grand Total</span>
                            <span class="text-xl font-bold text-indigo-600">
                                ₹{{ number_format((float) $order->total_amount, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Order Notes --}}
        @if ($order->notes)
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                    <h2 class="text-sm font-semibold text-gray-900">Order Notes</h2>
                </div>

                <div class="p-5 sm:p-6">
                    <p class="whitespace-pre-line text-sm leading-6 text-gray-700">{{ $order->notes }}</p>
                </div>
            </div>
        @endif

        {{-- Bottom Action --}}
        <div class="flex justify-end">
            <a href="{{ route('admin.orders.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                Back to Orders
            </a>
        </div>

    </div>
@endsection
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
