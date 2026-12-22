<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;
use App\Models\Product;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Retrieve products with search, filtering, and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:active,inactive'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $products = Product::query()
            ->when(!empty($validated['search']), function ($query) use ($validated) {
                $search = $validated['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when(isset($validated['status']), function ($query) use ($validated) {
                $query->where('status', $validated['status']);
            })
            ->latest()
            ->paginate($validated['per_page'] ?? 10);

        return response()->json([
            'message' => 'Products retrieved successfully.',
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request): JsonResponse
    {
        // Only administrators can create products.
        abort_unless($request->user()->role === 'admin', 403, 'Only administrators can create products.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $imageUrl = null;
        $imagePublicId = null;

        if ($request->hasFile('image')) {
            try {
                $cloudinary = new Cloudinary(config('cloudinary.cloud_url'));

                $uploadResult = $cloudinary->uploadApi()->upload(
                    $request->file('image')->getRealPath(),
                    [
                        'folder' => 'nexa-business/products',
                        'resource_type' => 'image',
                    ]
                );

                $imageUrl = $uploadResult['secure_url'];
                $imagePublicId = $uploadResult['public_id'];
            } catch (\Throwable $exception) {
                Log::error('API product image upload failed.', [
                    'message' => $exception->getMessage(),
                ]);

                return response()->json([
                    'message' => 'Unable to upload the product image. Please try again.',
                ], 500);
            }
        }

        try {
            $product = Product::create([
                ...$validated,
                'image' => $imageUrl,
                'image_public_id' => $imagePublicId,
            ]);
        } catch (\Throwable $exception) {
            // Avoid leaving an unused image in Cloudinary.
            if ($imagePublicId) {
                try {
                    $cloudinary->uploadApi()->destroy(
                        $imagePublicId,
                        ['resource_type' => 'image']
                    );
                } catch (\Throwable $cleanupException) {
                    Log::error('API product image cleanup failed.', [
                        'public_id' => $imagePublicId,
                        'message' => $cleanupException->getMessage(),
                    ]);
                }
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    /**
     * Retrieve a specific product.
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'message' => 'Product retrieved successfully.',
            'data' => $product,
        ]);
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        // Only administrators can update products.
        abort_unless(
            $request->user()?->role === 'admin',
            403,
            'Only administrators can update products.'
        );

        // Validate only the fields provided in the request.
        $validated = $request->validate([
            '_method' => ['sometimes', 'in:PATCH,PUT'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'sku' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'stock_quantity' => ['sometimes', 'required', 'integer', 'min:0'],
            'status' => ['sometimes', 'required', 'in:active,inactive'],
            'image' => [
                'sometimes',
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Extract the uploaded image separately from product data.
        $image = $validated['image'] ?? null;
        unset($validated['image']);

        $cloudinary = null;
        $newImagePublicId = null;
        $oldImagePublicId = $product->image_public_id;

        // Upload the replacement image if provided.
        if ($image) {
            try {
                $cloudinary = new Cloudinary(config('cloudinary.cloud_url'));

                $uploadResult = $cloudinary->uploadApi()->upload(
                    $image->getRealPath(),
                    [
                        'folder' => 'nexa-business/products',
                        'resource_type' => 'image',
                    ]
                );

                $validated['image'] = $uploadResult['secure_url'];
                $validated['image_public_id'] = $uploadResult['public_id'];

                $newImagePublicId = $uploadResult['public_id'];
            } catch (\Throwable $exception) {
                Log::error('API product image upload failed during update.', [
                    'product_id' => $product->id,
                    'message' => $exception->getMessage(),
                ]);

                return response()->json([
                    'message' => 'Unable to upload the product image. Please try again.',
                ], 500);
            }
        }

        // Update the database.
        try {
            $product->update($validated);
        } catch (\Throwable $exception) {

            // Clean up the newly uploaded image if database update fails.
            if ($newImagePublicId && $cloudinary) {
                try {
                    $cloudinary->uploadApi()->destroy(
                        $newImagePublicId,
                        ['resource_type' => 'image']
                    );
                } catch (\Throwable $cleanupException) {
                    Log::error('API product image cleanup failed during update.', [
                        'public_id' => $newImagePublicId,
                        'message' => $cleanupException->getMessage(),
                    ]);
                }
            }

            throw $exception;
        }

        // Delete the previous image only after the database update succeeds.
        if ($newImagePublicId && $oldImagePublicId) {
            try {
                $cloudinary->uploadApi()->destroy(
                    $oldImagePublicId,
                    ['resource_type' => 'image']
                );
            } catch (\Throwable $exception) {
                Log::error('Old API product image deletion failed.', [
                    'public_id' => $oldImagePublicId,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Product updated successfully.',
            'data' => $product->fresh(),
        ]);
    }

    /**
     * Delete an existing product.
     */
    public function destroy(Product $product): JsonResponse
    {
        // Only administrators can delete products.
        abort_unless(
            request()->user()?->role === 'admin',
            403,
            'Only administrators can delete products.'
        );

        $imagePublicId = $product->image_public_id;

        // Delete the product from the database first.
        // Existing order relationships may prevent deletion.
        $product->delete();

        // Delete the Cloudinary image after successful database deletion.
        if ($imagePublicId) {
            try {
                $cloudinary = new Cloudinary(config('cloudinary.cloud_url'));

                $cloudinary->uploadApi()->destroy(
                    $imagePublicId,
                    ['resource_type' => 'image']
                );
            } catch (\Throwable $exception) {
                Log::error('API product image deletion failed.', [
                    'product_id' => $product->id,
                    'public_id' => $imagePublicId,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}
