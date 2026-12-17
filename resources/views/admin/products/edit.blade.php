@extends('layouts.app')

@section('title', 'Edit Product')
@section('page-heading', 'Edit Product')

@section('content')
    <div class="space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-gray-900">
                Dashboard
            </a>
            <span>/</span>
            <a href="{{ route('admin.products.index') }}" class="hover:text-gray-900">
                Products
            </a>
            <span>/</span>
            <span>Edit Product</span>
        </div>

        {{-- Page Header --}}
        <div>
            <h2 class="text-2xl font-semibold text-gray-900">
                Edit Product
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Update the product information below.
            </p>
        </div>

        {{-- Form --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6">

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">

                @csrf
                @method('PUT')

                {{-- Product Name and SKU --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                            Product Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                            placeholder="Enter product name"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sku" class="mb-2 block text-sm font-medium text-gray-700">
                            SKU <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
                            placeholder="e.g. PROD-001"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">

                        @error('sku')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                        Description
                    </label>

                    <textarea id="description" name="description" rows="4" placeholder="Enter product description"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Product Image --}}
                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-gray-700">
                        Product Image
                    </label>

                    {{-- Current Product Image --}}
                    @if ($product->image)
                        <div class="mb-4">
                            <p class="mb-2 text-xs font-medium text-gray-500">
                                Current Image
                            </p>

                            <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                class="h-24 w-24 rounded-xl border border-gray-200 object-cover">
                        </div>
                    @endif

                    {{-- Replacement Image --}}
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-700
                        file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2.5
                        file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200">

                    <p class="mt-1 text-xs text-gray-500">
                        Select a new image only if you want to replace the current one.
                        Accepted formats: JPG, JPEG, PNG, WebP. Maximum size: 2 MB.
                    </p>

                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Price and Stock --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label for="price" class="mb-2 block text-sm font-medium text-gray-700">
                            Price (₹) <span class="text-red-500">*</span>
                        </label>

                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}"
                            min="0" step="0.01" placeholder="0.00"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">

                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock_quantity" class="mb-2 block text-sm font-medium text-gray-700">
                            Stock Quantity <span class="text-red-500">*</span>
                        </label>

                        <input type="number" id="stock_quantity" name="stock_quantity"
                            value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" step="1"
                            placeholder="Enter stock quantity"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">

                        @error('stock_quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                        Product Status <span class="text-red-500">*</span>
                    </label>

                    <select id="status" name="status"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">

                        <option value="active" @selected(old('status', $product->status) === 'active')>
                            Active
                        </option>

                        <option value="inactive" @selected(old('status', $product->status) === 'inactive')>
                            Inactive
                        </option>

                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">

                    <a href="{{ route('admin.products.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700">
                        Update Product
                    </button>

                </div>

            </form>

        </div>

    </div>
@endsection
