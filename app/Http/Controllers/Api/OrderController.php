<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Retrieve orders with search, filtering, and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => [
                'nullable',
                'in:pending,processing,completed,cancelled',
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $orders = Order::query()
            ->with(['customer', 'items.product'])
            ->when(!empty($validated['search']), function ($query) use ($validated) {
                $search = $validated['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when(isset($validated['status']), function ($query) use ($validated) {
                $query->where('status', $validated['status']);
            })
            ->latest()
            ->paginate($validated['per_page'] ?? 10);

        return response()->json([
            'message' => 'Orders retrieved successfully.',
            'data' => $orders->items(),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /**
     * Create a new order and update product inventory.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_date' => ['required', 'date', 'before_or_equal:today'],
            'tax_amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'discount_amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated) {

            // Verify the customer is active.
            $customer = Customer::whereKey($validated['customer_id'])
                ->lockForUpdate()
                ->first();

            if (!$customer || $customer->status !== 'active') {
                throw ValidationException::withMessages([
                    'customer_id' => 'The selected customer is not active.',
                ]);
            }

            // Lock products in a consistent order.
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotalCents = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);

                if (!$product || $product->status !== 'active') {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected products are unavailable.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($quantity > $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$product->name}. Available stock: {$product->stock_quantity}.",
                    ]);
                }

                // Calculate using integer paise to avoid floating-point errors.
                $unitPriceCents = (int) round((float) $product->price * 100);
                $lineTotalCents = $unitPriceCents * $quantity;

                $subtotalCents += $lineTotalCents;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => number_format($unitPriceCents / 100, 2, '.', ''),
                    'total_price' => number_format($lineTotalCents / 100, 2, '.', ''),
                ];
            }

            $taxCents = (int) round((float) $validated['tax_amount'] * 100);
            $discountCents = (int) round((float) $validated['discount_amount'] * 100);

            if ($discountCents > $subtotalCents + $taxCents) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'Discount cannot exceed the subtotal plus tax.',
                ]);
            }

            $totalCents = $subtotalCents + $taxCents - $discountCents;

            // Create the order.
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => 'NB-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8)),
                'order_date' => $validated['order_date'],
                'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
                'tax_amount' => number_format($taxCents / 100, 2, '.', ''),
                'discount_amount' => number_format($discountCents / 100, 2, '.', ''),
                'total_amount' => number_format($totalCents / 100, 2, '.', ''),
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create order items and deduct stock.
            foreach ($orderItems as $item) {
                $order->items()->create($item);

                $products->get($item['product_id'])
                    ->decrement('stock_quantity', $item['quantity']);
            }

            return $order;
        });

        $order->load(['customer', 'items.product']);

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $order,
        ], 201);
    }

    /**
     * Update an existing order.
     */
    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'order_date' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'status' => ['sometimes', 'required', 'in:pending,processing,completed,cancelled'],
            'tax_amount' => ['sometimes', 'required', 'numeric', 'min:0', 'decimal:0,2'],
            'discount_amount' => ['sometimes', 'required', 'numeric', 'min:0', 'decimal:0,2'],
            'notes' => ['sometimes', 'nullable', 'string'],
        ]);

        $updatedOrder = DB::transaction(function () use ($order, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $lockedOrder->status;
            $newStatus = $validated['status'] ?? $currentStatus;

            if (
                in_array($currentStatus, ['completed', 'cancelled'], true)
                && $newStatus !== $currentStatus
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Completed or cancelled orders cannot change their status.',
                ]);
            }

            $allowedTransitions = [
                'pending' => ['pending', 'processing', 'cancelled'],
                'processing' => ['processing', 'completed', 'cancelled'],
                'completed' => ['completed'],
                'cancelled' => ['cancelled'],
            ];

            if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'This order status transition is not allowed.',
                ]);
            }

            $taxCents = (int) round(
                (float) ($validated['tax_amount'] ?? $lockedOrder->tax_amount) * 100
            );

            $discountCents = (int) round(
                (float) ($validated['discount_amount'] ?? $lockedOrder->discount_amount) * 100
            );

            $subtotalCents = (int) round((float) $lockedOrder->subtotal * 100);

            if ($discountCents > $subtotalCents + $taxCents) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'Discount cannot exceed the subtotal plus tax.',
                ]);
            }

            $totalCents = $subtotalCents + $taxCents - $discountCents;

            // Restore stock only when the order is cancelled for the first time.
            if ($currentStatus !== 'cancelled' && $newStatus === 'cancelled') {

                $orderItems = $lockedOrder->items()
                    ->orderBy('product_id')
                    ->get();

                $productIds = $orderItems->pluck('product_id')
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($orderItems as $item) {
                    $product = $products->get($item->product_id);

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'status' => 'A product associated with this order could not be found.',
                        ]);
                    }

                    $product->increment('stock_quantity', $item->quantity);
                }
            }

            $lockedOrder->update([
                'order_date' => $validated['order_date'] ?? $lockedOrder->order_date,
                'tax_amount' => number_format($taxCents / 100, 2, '.', ''),
                'discount_amount' => number_format($discountCents / 100, 2, '.', ''),
                'total_amount' => number_format($totalCents / 100, 2, '.', ''),
                'status' => $newStatus,
                'notes' => array_key_exists('notes', $validated)
                    ? $validated['notes']
                    : $lockedOrder->notes,
            ]);

            return $lockedOrder;
        });

        $updatedOrder->load(['customer', 'items.product']);

        return response()->json([
            'message' => 'Order updated successfully.',
            'data' => $updatedOrder,
        ]);
    }

    /**
     * Retrieve a specific order with customer and product details.
     */
    public function show(Order $order): JsonResponse
    {
        $order->load(['customer', 'items.product']);

        return response()->json([
            'message' => 'Order retrieved successfully.',
            'data' => $order,
        ]);
    }

    public function destroy(Order $order): JsonResponse
    {
        $deleted = DB::transaction(function () use ($order) {
            // Lock the order to prevent conflicting operations.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Protect processing and completed order history.
            if (in_array($lockedOrder->status, ['processing', 'completed'], true)) {
                return false;
            }

            // Restore stock only for pending orders.
            if ($lockedOrder->status === 'pending') {
                $orderItems = $lockedOrder->items()
                    ->orderBy('product_id')
                    ->get();

                $productIds = $orderItems->pluck('product_id')
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($orderItems as $item) {
                    $product = $products->get($item->product_id);

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'order' => 'A product associated with this order could not be found.',
                        ]);
                    }

                    $product->increment('stock_quantity', $item->quantity);
                }
            }

            // Delete order items explicitly before deleting the order.
            $lockedOrder->items()->delete();

            $lockedOrder->delete();

            return true;
        });

        if (!$deleted) {
            return response()->json([
                'message' => 'Processing or completed orders cannot be deleted.',
            ], 409);
        }

        return response()->json([
            'message' => 'Order deleted successfully.',
        ]);
    }
}
