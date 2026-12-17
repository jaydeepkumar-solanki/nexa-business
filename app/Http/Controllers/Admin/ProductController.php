<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Cloudinary\Cloudinary;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $products = Product::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
                Log::error('Cloudinary product image upload failed.', [
                    'message' => $exception->getMessage(),
                ]);

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Unable to upload the product image. Please try again.',
                    ]);
            }
        }

        Product::create([
            ...$validated,
            'image' => $imageUrl,
            'image_public_id' => $imagePublicId,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Product $product): RedirectResponse
    {
        // Validate product information and optional replacement image.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:100',
                \Illuminate\Validation\Rule::unique('products', 'sku')
                    ->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Keep the existing image details unless a replacement is uploaded.
        $oldImagePublicId = $product->image_public_id;
        $newImagePublicId = null;
        $cloudinary = null;

        // Upload a replacement image only when a new file is selected.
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

                $validated['image'] = $uploadResult['secure_url'];
                $validated['image_public_id'] = $uploadResult['public_id'];

                $newImagePublicId = $uploadResult['public_id'];
            } catch (\Throwable $exception) {
                Log::error('Cloudinary product image replacement failed.', [
                    'product_id' => $product->id,
                    'message' => $exception->getMessage(),
                ]);

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Unable to upload the replacement image. Please try again.',
                    ]);
            }
        } else {
            // Never overwrite the existing image when no new file is selected.
            unset($validated['image']);

            // Preserve the existing Cloudinary public ID.
            $validated['image_public_id'] = $product->image_public_id;
        }

        try {
            // Save the updated product information.
            $product->update($validated);
        } catch (\Throwable $exception) {
            // If the database update fails, remove the newly uploaded image.
            if ($newImagePublicId && $cloudinary) {
                try {
                    $cloudinary->uploadApi()->destroy(
                        $newImagePublicId,
                        ['resource_type' => 'image']
                    );
                } catch (\Throwable $cleanupException) {
                    Log::error('Failed to clean up replacement Cloudinary image.', [
                        'product_id' => $product->id,
                        'public_id' => $newImagePublicId,
                        'message' => $cleanupException->getMessage(),
                    ]);
                }
            }

            throw $exception;
        }

        // Delete the old Cloudinary image only after the database update succeeds.
        if ($newImagePublicId && $oldImagePublicId) {
            try {
                $cloudinary->uploadApi()->destroy(
                    $oldImagePublicId,
                    ['resource_type' => 'image']
                );
            } catch (\Throwable $exception) {
                Log::error('Failed to delete old Cloudinary product image.', [
                    'product_id' => $product->id,
                    'public_id' => $oldImagePublicId,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Product $product): RedirectResponse
    {
        // Store the Cloudinary public ID before deleting the product.
        $imagePublicId = $product->image_public_id;

        // Delete the product from the database.
        $product->delete();

        // Delete its Cloudinary image if one exists.
        if ($imagePublicId) {
            try {
                $cloudinary = new Cloudinary(config('cloudinary.cloud_url'));

                $cloudinary->uploadApi()->destroy(
                    $imagePublicId,
                    ['resource_type' => 'image']
                );
            } catch (\Throwable $exception) {
                Log::error('Cloudinary product image deletion failed.', [
                    'public_id' => $imagePublicId,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
