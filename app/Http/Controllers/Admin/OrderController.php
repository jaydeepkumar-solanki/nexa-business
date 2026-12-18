<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,processing,completed,cancelled'],
        ]);

        $orders = Order::with('customer')
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($validated['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create(): View
    {
        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $products = Product::where('status', 'active')
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'price', 'stock_quantity']);

        return view('admin.orders.create', compact(
            'customers',
            'products'
        ));
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => [
                'required',
                'exists:customers,id',
            ],
            'order_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'tax_amount' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'discount_amount' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.product_id' => [
                'required',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            // Verify the customer is still active.
            $customer = Customer::whereKey($validated['customer_id'])
                ->lockForUpdate()
                ->first();

            if (!$customer || $customer->status !== 'active') {
                throw ValidationException::withMessages([
                    'customer_id' => 'The selected customer is not active.',
                ]);
            }

            // Lock products in a consistent order to prevent
            // simultaneous orders from overselling stock.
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

                // Work in paise (integer cents) to avoid
                // floating-point errors in financial calculations.
                $unitPriceCents = (int) round(
                    (float) $product->price * 100
                );

                $lineTotalCents = $unitPriceCents * $quantity;

                $subtotalCents += $lineTotalCents;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => number_format(
                        $unitPriceCents / 100,
                        2,
                        '.',
                        ''
                    ),
                    'total_price' => number_format(
                        $lineTotalCents / 100,
                        2,
                        '.',
                        ''
                    ),
                ];
            }

            $taxCents = (int) round(
                (float) $validated['tax_amount'] * 100
            );

            $discountCents = (int) round(
                (float) $validated['discount_amount'] * 100
            );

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

            // Create order items and reduce product stock.
            foreach ($orderItems as $item) {
                $order->items()->create($item);

                $products->get($item['product_id'])
                    ->decrement('stock_quantity', $item['quantity']);
            }
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order): View
    {
        $order->load([
            'customer',
            'items.product',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order): View
    {
        // Prevent editing completed or cancelled orders.
        if (in_array($order->status, ['completed', 'cancelled'], true)) {
            abort(403, 'Completed or cancelled orders cannot be edited.');
        }

        $order->load([
            'customer',
            'items.product',
        ]);

        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified order.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'status' => [
                'required',
                'in:pending,processing,completed,cancelled',
            ],
            'tax_amount' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'discount_amount' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {

            // Lock the order to prevent simultaneous conflicting updates.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();


            $currentStatus = $lockedOrder->status;

            // Prevent ALL modifications to completed or cancelled orders.
            if (in_array($currentStatus, ['completed', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Completed or cancelled orders cannot be edited.',
                ]);
            }

            $newStatus = $validated['status'];

            // Completed and cancelled orders cannot be reopened or changed.
            if (
                in_array($currentStatus, ['completed', 'cancelled'], true)
                && $newStatus !== $currentStatus
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Completed or cancelled orders cannot change their status.',
                ]);
            }

            // Enforce the allowed order status transitions.
            $allowedTransitions = [
                'pending' => ['pending', 'processing', 'cancelled'],
                'processing' => ['processing', 'completed', 'cancelled'],
                'completed' => ['completed'],
                'cancelled' => ['cancelled'],
            ];

            if (!in_array(
                $newStatus,
                $allowedTransitions[$currentStatus] ?? [],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => 'This order status transition is not allowed.',
                ]);
            }

            // Convert monetary values into paise for accurate calculations.
            $toPaise = static fn($amount): int =>
            (int) round((float) $amount * 100);

            $subtotalPaise = $toPaise($lockedOrder->subtotal);
            $taxPaise = $toPaise($validated['tax_amount']);
            $discountPaise = $toPaise($validated['discount_amount']);

            if ($discountPaise > $subtotalPaise + $taxPaise) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'Discount cannot exceed the subtotal plus tax.',
                ]);
            }

            $totalPaise = $subtotalPaise + $taxPaise - $discountPaise;

            // Restore inventory only when an order is cancelled for the first time.
            if (
                $currentStatus !== 'cancelled'
                && $newStatus === 'cancelled'
            ) {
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

            // Update permitted order information.
            $lockedOrder->update([
                'order_date' => $validated['order_date'],
                'tax_amount' => number_format($taxPaise / 100, 2, '.', ''),
                'discount_amount' => number_format($discountPaise / 100, 2, '.', ''),
                'total_amount' => number_format($totalPaise / 100, 2, '.', ''),
                'status' => $newStatus,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
