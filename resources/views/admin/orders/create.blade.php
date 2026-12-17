@extends('layouts.app')

@section('title', 'Create Order')
@section('page-heading', 'Create Order')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="text-gray-500 transition hover:text-indigo-600">Dashboard</a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('admin.orders.index') }}" class="text-gray-500 transition hover:text-indigo-600">Orders</a>
            <span class="text-gray-300">/</span>
            <span class="font-medium text-gray-900">Create Order</span>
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
                        Create Order
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Create a new customer order with products and pricing details.
                    </p>
                </div>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Please correct the following errors:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST" id="order-form">
            @csrf

            {{-- Order Information --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                    <h2 class="text-sm font-semibold text-gray-900">Order Information</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Select the customer and order date.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

                    <div>
                        <label for="customer_id" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Customer <span class="text-red-500">*</span>
                        </label>

                        <select name="customer_id" id="customer_id" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Select a customer</option>

                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>

                        @error('customer_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="order_date" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Order Date <span class="text-red-500">*</span>
                        </label>

                        <input type="date" name="order_date" id="order_date"
                            value="{{ old('order_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('order_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Order Products --}}
            <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div
                    class="flex flex-col justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Order Products</h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Add the products and quantities for this order.
                        </p>
                    </div>

                    <button type="button" id="add-product"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        <span class="text-lg leading-none">+</span>
                        Add Product
                    </button>
                </div>

                <div class="space-y-4 p-5 sm:p-6" id="product-rows">
                    {{-- Dynamic product rows are inserted here --}}
                </div>

                @error('items')
                    <p class="px-5 pb-4 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Order Summary --}}
            <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                    <h2 class="text-sm font-semibold text-gray-900">Order Summary</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Review the calculated order amounts.
                    </p>
                </div>

                <div class="space-y-4 p-5 sm:p-6">

                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-gray-600">Subtotal</span>
                        <span id="subtotal-display" class="font-semibold text-gray-900">₹0.00</span>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="tax_amount" class="mb-1.5 block text-sm font-medium text-gray-700">
                                Tax Amount (₹)
                            </label>
                            <input type="number" name="tax_amount" id="tax_amount" value="{{ old('tax_amount', 0) }}"
                                min="0" step="0.01" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            @error('tax_amount')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="discount_amount" class="mb-1.5 block text-sm font-medium text-gray-700">
                                Discount Amount (₹)
                            </label>
                            <input type="number" name="discount_amount" id="discount_amount"
                                value="{{ old('discount_amount', 0) }}" min="0" step="0.01" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            @error('discount_amount')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-base font-bold text-gray-900">Grand Total</span>
                            <span id="grand-total-display" class="text-xl font-bold text-indigo-600">₹0.00</span>
                        </div>
                        <p class="mt-1 text-right text-xs text-gray-500">
                            Subtotal + Tax - Discount
                        </p>
                    </div>

                </div>
            </div>

            {{-- Order Notes --}}
            <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                    <h2 class="text-sm font-semibold text-gray-900">Additional Notes</h2>
                    <p class="mt-1 text-xs text-gray-500">Optional information about this order.</p>
                </div>

                <div class="p-5 sm:p-6">
                    <textarea name="notes" id="notes" rows="4" placeholder="Enter any additional order notes..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <a href="{{ route('admin.orders.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Create Order
                </button>
            </div>

        </form>
    </div>

    {{-- Dynamic Product Row Template --}}
    <template id="product-row-template">
        <div class="product-row rounded-lg border border-gray-200 bg-gray-50 p-4">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-gray-800">Order Item</h3>

                <button type="button"
                    class="remove-product rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">
                    Remove
                </button>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="lg:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Product <span class="text-red-500">*</span>
                    </label>

                    <select name="items[__INDEX__][product_id]" required
                        class="product-select w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">Select a product</option>

                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock_quantity }}">
                                {{ $product->name }} ({{ $product->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Quantity <span class="text-red-500">*</span>
                    </label>

                    <input type="number" name="items[__INDEX__][quantity]"
                        class="quantity-input w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        min="1" value="1" required>
                    <p class="mt-1 text-xs text-gray-500 stock-label">Available stock: —</p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Unit Price
                    </label>
                    <p class="unit-price flex h-[42px] items-center text-sm font-semibold text-gray-900">
                        ₹0.00
                    </p>
                </div>

            </div>

            <div class="mt-4 flex justify-end border-t border-gray-200 pt-3">
                <p class="text-sm text-gray-600">
                    Line Total:
                    <span class="line-total ml-1 font-bold text-gray-900">₹0.00</span>
                </p>
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productRows = document.getElementById('product-rows');
            const template = document.getElementById('product-row-template');
            const addProductButton = document.getElementById('add-product');
            const subtotalDisplay = document.getElementById('subtotal-display');
            const grandTotalDisplay = document.getElementById('grand-total-display');
            const taxInput = document.getElementById('tax_amount');
            const discountInput = document.getElementById('discount_amount');

            let rowIndex = 0;

            function formatCurrency(amount) {
                return new Intl.NumberFormat('en-IN', {
                    style: 'currency',
                    currency: 'INR'
                }).format(amount);
            }

            function addProductRow() {
                const fragment = template.content.cloneNode(true);

                fragment.querySelectorAll('[name]').forEach(function(field) {
                    field.name = field.name.replaceAll('__INDEX__', rowIndex);
                });

                const row = fragment.querySelector('.product-row');
                const productSelect = fragment.querySelector('.product-select');
                const quantityInput = fragment.querySelector('.quantity-input');
                const removeButton = fragment.querySelector('.remove-product');

                productSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const stock = Number(selectedOption.dataset.stock || 0);

                    quantityInput.max = stock || 1;
                    quantityInput.value = 1;

                    row.querySelector('.stock-label').textContent =
                        stock > 0 ? 'Available stock: ' + stock : 'Select a product';

                    updateRow(row);
                });

                quantityInput.addEventListener('input', function() {
                    updateRow(row);
                });

                removeButton.addEventListener('click', function() {
                    row.remove();
                    updateOrderSummary();
                });

                productRows.appendChild(fragment);

                rowIndex++;
                updateOrderSummary();
            }

            function updateRow(row) {
                const productSelect = row.querySelector('.product-select');
                const quantityInput = row.querySelector('.quantity-input');
                const selectedOption = productSelect.options[productSelect.selectedIndex];

                const price = Number(selectedOption.dataset.price || 0);
                const stock = Number(selectedOption.dataset.stock || 0);
                const quantity = Math.max(0, Number(quantityInput.value || 0));

                row.querySelector('.unit-price').textContent = formatCurrency(price);
                row.querySelector('.line-total').textContent =
                    formatCurrency(price * quantity);

                if (quantity > stock && stock > 0) {
                    quantityInput.setCustomValidity('Quantity cannot exceed available stock.');
                } else {
                    quantityInput.setCustomValidity('');
                }

                updateOrderSummary();
            }

            function updateOrderSummary() {
                let subtotal = 0;

                productRows.querySelectorAll('.product-row').forEach(function(row) {
                    const productSelect = row.querySelector('.product-select');
                    const quantityInput = row.querySelector('.quantity-input');
                    const selectedOption = productSelect.options[productSelect.selectedIndex];

                    const price = Number(selectedOption.dataset.price || 0);
                    const quantity = Number(quantityInput.value || 0);

                    if (productSelect.value && quantity > 0) {
                        subtotal += price * quantity;
                    }
                });

                const tax = Math.max(0, Number(taxInput.value || 0));
                const discount = Math.max(0, Number(discountInput.value || 0));
                const grandTotal = Math.max(0, subtotal + tax - discount);

                subtotalDisplay.textContent = formatCurrency(subtotal);
                grandTotalDisplay.textContent = formatCurrency(grandTotal);
            }

            addProductButton.addEventListener('click', addProductRow);
            taxInput.addEventListener('input', updateOrderSummary);
            discountInput.addEventListener('input', updateOrderSummary);

            // Start with one product row.
            addProductRow();
        });
    </script>
@endsection
