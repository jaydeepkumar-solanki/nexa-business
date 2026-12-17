@extends('layouts.app')

@section('title', 'Edit Order')
@section('page-heading', 'Edit Order')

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

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">
                Dashboard
            </a>
            <span>/</span>
            <a href="{{ route('admin.orders.index') }}" class="hover:text-indigo-600">
                Orders
            </a>
            <span>/</span>
            <span class="font-medium text-gray-700">Edit Order</span>
        </div>

        {{-- Page Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M19.5 7.125L16.875 4.5M12 20.25H5.25A2.25 2.25 0 013 18V5.25A2.25 2.25 0 015.25 3H12" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-xl font-bold tracking-tight text-gray-900">
                        Edit Order
                    </h2>
                    <p class="text-sm text-gray-500">
                        Update order information for {{ $order->order_number }}.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.orders.show', $order) }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                Cancel
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="mb-2 text-sm font-semibold text-red-700">
                    Please correct the following errors:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Order Information --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">
                        Order Information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Update the order date, status, and financial details.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    {{-- Order Number --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Order Number
                        </label>
                        <input type="text" value="{{ $order->order_number }}" disabled
                            class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-500">
                    </div>

                    {{-- Order Date --}}
                    <div>
                        <label for="order_date" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Order Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="order_date" id="order_date" max="{{ now()->toDateString() }}"
                            value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        @error('order_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Order Status --}}
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Order Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                            <option value="pending" @selected(old('status', $order->status) === 'pending')>
                                Pending
                            </option>
                            <option value="processing" @selected(old('status', $order->status) === 'processing')>
                                Processing
                            </option>
                            <option value="completed" @selected(old('status', $order->status) === 'completed')>
                                Completed
                            </option>
                            <option value="cancelled" @selected(old('status', $order->status) === 'cancelled')>
                                Cancelled
                            </option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">
                            Stock adjustments will be handled when the status is updated.
                        </p>
                    </div>

                    {{-- Tax --}}
                    <div>
                        <label for="tax_amount" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Tax Amount (₹) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="tax_amount" id="tax_amount" min="0" step="0.01" required
                            value="{{ old('tax_amount', $order->tax_amount) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        @error('tax_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Discount --}}
                    <div>
                        <label for="discount_amount" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Discount Amount (₹) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="discount_amount" id="discount_amount" min="0" step="0.01"
                            required value="{{ old('discount_amount', $order->discount_amount) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        @error('discount_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Customer Information --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">
                        Customer Information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        The customer associated with this order cannot be changed.
                    </p>
                </div>

                <div class="flex items-center gap-4 p-6">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                        {{ strtoupper(substr($order->customer->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="font-semibold text-gray-900">
                            {{ $order->customer->name }}
                        </p>
                        <p class="text-sm text-gray-500">
                            {{ $order->customer->email }}
                        </p>
                        @if ($order->customer->phone)
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $order->customer->phone }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Ordered Products --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">
                        Ordered Products
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Product selections, quantities, and prices are locked after order creation.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[650px] divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Product
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    SKU
                                </th>
                                <th
                                    class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Unit Price
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Quantity
                                </th>
                                <th
                                    class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Total
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($order->items as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $item->product->name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $item->product->sku }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm text-gray-700">
                                        ₹{{ number_format((float) $item->unit_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm text-gray-700">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                        ₹{{ number_format((float) $item->total_price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Financial Summary --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">
                        Financial Summary
                    </h3>
                </div>

                <div class="space-y-3 p-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium text-gray-900">
                            ₹{{ number_format((float) $order->subtotal, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Current Tax</span>
                        <span class="font-medium text-gray-900">
                            ₹{{ number_format((float) $order->tax_amount, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Current Discount</span>
                        <span class="font-medium text-gray-900">
                            ₹{{ number_format((float) $order->discount_amount, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between border-t border-gray-200 pt-4">
                        <span class="text-base font-semibold text-gray-900">
                            Current Grand Total
                        </span>
                        <span class="text-lg font-bold text-indigo-600">
                            ₹{{ number_format((float) $order->total_amount, 2) }}
                        </span>
                    </div>

                    <p class="text-xs text-gray-500">
                        The grand total will be recalculated when you save your changes.
                    </p>
                </div>
            </div>

            {{-- Notes --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">
                        Order Notes
                    </h3>
                </div>

                <div class="p-6">
                    <label for="notes" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Notes
                    </label>
                    <textarea name="notes" id="notes" rows="4" placeholder="Enter any additional order notes..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('notes', $order->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <a href="{{ route('admin.orders.show', $order) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Update Order
                </button>
            </div>

        </form>
    </div>
@endsection
