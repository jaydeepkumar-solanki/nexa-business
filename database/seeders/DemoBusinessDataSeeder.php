<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoBusinessDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            /*
            |--------------------------------------------------------------------------
            | 1. Demo Products
            |--------------------------------------------------------------------------
            */

            $products = [
                ['name' => 'Wireless Keyboard', 'sku' => 'NB-EL-001', 'description' => 'Slim wireless keyboard for everyday office use.', 'price' => '1499.00', 'stock_quantity' => 45],
                ['name' => 'Wireless Mouse', 'sku' => 'NB-EL-002', 'description' => 'Ergonomic wireless mouse with precision tracking.', 'price' => '799.00', 'stock_quantity' => 60],
                ['name' => 'USB-C Hub 7-in-1', 'sku' => 'NB-EL-003', 'description' => 'Multiport USB-C hub for laptops and workstations.', 'price' => '2499.00', 'stock_quantity' => 25],
                ['name' => 'Laptop Stand', 'sku' => 'NB-AC-001', 'description' => 'Adjustable aluminium laptop stand.', 'price' => '1199.00', 'stock_quantity' => 35],
                ['name' => 'Full HD Webcam', 'sku' => 'NB-EL-004', 'description' => 'Full HD webcam for meetings and video calls.', 'price' => '3499.00', 'stock_quantity' => 18],
                ['name' => 'Noise Cancelling Headphones', 'sku' => 'NB-EL-005', 'description' => 'Comfortable headphones with noise cancellation.', 'price' => '4999.00', 'stock_quantity' => 20],
                ['name' => '24-inch Monitor', 'sku' => 'NB-MN-001', 'description' => 'Full HD monitor for professional workspaces.', 'price' => '11999.00', 'stock_quantity' => 12],
                ['name' => 'Mechanical Keyboard', 'sku' => 'NB-EL-006', 'description' => 'Mechanical keyboard designed for productivity.', 'price' => '3299.00', 'stock_quantity' => 15],
                ['name' => 'Office Desk Lamp', 'sku' => 'NB-OF-001', 'description' => 'LED desk lamp with adjustable brightness.', 'price' => '899.00', 'stock_quantity' => 40],
                ['name' => 'Ergonomic Office Chair', 'sku' => 'NB-OF-002', 'description' => 'Ergonomic chair for comfortable office seating.', 'price' => '8499.00', 'stock_quantity' => 8, 'status' => 'inactive'],
            ];

            $productIds = [];

            foreach ($products as $product) {
                $existing = DB::table('products')
                    ->where('sku', $product['sku'])
                    ->first();

                if ($existing) {
                    $productIds[$product['sku']] = $existing->id;
                    continue;
                }

                $product['status'] = $product['status'] ?? 'active';
                $product['image'] = null;
                $product['created_at'] = $now;
                $product['updated_at'] = $now;

                $productIds[$product['sku']] = DB::table('products')
                    ->insertGetId($product);
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Demo Customers
            |--------------------------------------------------------------------------
            */

            $customers = [
                ['name' => 'Aarav Mehta', 'email' => 'aarav@example.com', 'phone' => '9000000001', 'company_name' => 'Mehta Technologies', 'address' => 'Alkapuri', 'city' => 'Vadodara', 'state' => 'Gujarat', 'country' => 'India', 'postal_code' => '390007'],
                ['name' => 'Priya Shah', 'email' => 'priya@example.com', 'phone' => '9000000002', 'company_name' => 'Bright Solutions', 'address' => 'Satellite Road', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'country' => 'India', 'postal_code' => '380015'],
                ['name' => 'Rohan Patel', 'email' => 'rohan@example.com', 'phone' => '9000000003', 'company_name' => 'Patel Consulting', 'address' => 'Adajan', 'city' => 'Surat', 'state' => 'Gujarat', 'country' => 'India', 'postal_code' => '395009'],
                ['name' => 'Ananya Desai', 'email' => 'ananya@example.com', 'phone' => '9000000004', 'company_name' => 'Creative Minds Studio', 'address' => 'Andheri West', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'country' => 'India', 'postal_code' => '400053'],
                ['name' => 'Karan Joshi', 'email' => 'karan@example.com', 'phone' => '9000000005', 'company_name' => 'Joshi Enterprises', 'address' => 'Baner', 'city' => 'Pune', 'state' => 'Maharashtra', 'country' => 'India', 'postal_code' => '411045'],
                ['name' => 'Neha Trivedi', 'email' => 'neha@example.com', 'phone' => '9000000006', 'company_name' => 'NextGen Systems', 'address' => 'Whitefield', 'city' => 'Bengaluru', 'state' => 'Karnataka', 'country' => 'India', 'postal_code' => '560066'],
                ['name' => 'Rahul Verma', 'email' => 'rahul@example.com', 'phone' => '9000000007', 'company_name' => 'Verma Digital', 'address' => 'Vesu', 'city' => 'Surat', 'state' => 'Gujarat', 'country' => 'India', 'postal_code' => '395007'],
                ['name' => 'Isha Kapoor', 'email' => 'isha@example.com', 'phone' => '9000000008', 'company_name' => 'Kapoor Business Group', 'address' => 'Gota', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'country' => 'India', 'postal_code' => '382481'],
            ];

            $customerIds = [];

            foreach ($customers as $customer) {
                $existing = DB::table('customers')
                    ->where('email', $customer['email'])
                    ->first();

                if ($existing) {
                    $customerIds[$customer['email']] = $existing->id;
                    continue;
                }

                $customer['status'] = 'active';
                $customer['created_at'] = $now;
                $customer['updated_at'] = $now;

                $customerIds[$customer['email']] = DB::table('customers')
                    ->insertGetId($customer);
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Demo Orders and Order Items
            |--------------------------------------------------------------------------
            */

            $orders = [
                [
                    'number' => 'NB-DEMO-001',
                    'customer' => 'aarav@example.com',
                    'days_ago' => 12,
                    'status' => 'completed',
                    'items' => [['NB-EL-001', 2]],
                ],
                [
                    'number' => 'NB-DEMO-002',
                    'customer' => 'priya@example.com',
                    'days_ago' => 10,
                    'status' => 'completed',
                    'items' => [['NB-EL-003', 1], ['NB-EL-002', 2]],
                ],
                [
                    'number' => 'NB-DEMO-003',
                    'customer' => 'rohan@example.com',
                    'days_ago' => 7,
                    'status' => 'processing',
                    'items' => [['NB-MN-001', 1]],
                ],
                [
                    'number' => 'NB-DEMO-004',
                    'customer' => 'ananya@example.com',
                    'days_ago' => 5,
                    'status' => 'processing',
                    'items' => [['NB-EL-004', 1], ['NB-AC-001', 1]],
                ],
                [
                    'number' => 'NB-DEMO-005',
                    'customer' => 'karan@example.com',
                    'days_ago' => 3,
                    'status' => 'pending',
                    'items' => [['NB-EL-005', 1]],
                ],
                [
                    'number' => 'NB-DEMO-006',
                    'customer' => 'neha@example.com',
                    'days_ago' => 2,
                    'status' => 'pending',
                    'items' => [['NB-EL-006', 2]],
                ],
                [
                    'number' => 'NB-DEMO-007',
                    'customer' => 'rahul@example.com',
                    'days_ago' => 1,
                    'status' => 'cancelled',
                    'items' => [['NB-OF-001', 2]],
                ],
                [
                    'number' => 'NB-DEMO-008',
                    'customer' => 'isha@example.com',
                    'days_ago' => 0,
                    'status' => 'completed',
                    'items' => [['NB-EL-002', 3]],
                ],
            ];

            foreach ($orders as $orderData) {
                // Do not duplicate existing demo orders.
                $existingOrder = DB::table('orders')
                    ->where('order_number', $orderData['number'])
                    ->first();

                if ($existingOrder) {
                    continue;
                }

                $subtotalCents = 0;
                $orderItems = [];

                foreach ($orderData['items'] as [$sku, $quantity]) {
                    if (!isset($productIds[$sku])) {
                        throw new RuntimeException("Demo product not found: {$sku}");
                    }

                    $product = DB::table('products')
                        ->where('id', $productIds[$sku])
                        ->first();

                    if (!$product) {
                        throw new RuntimeException("Product record missing: {$sku}");
                    }

                    if ($product->status !== 'active') {
                        throw new RuntimeException("Cannot order inactive product: {$sku}");
                    }

                    $unitPriceCents = (int) round((float) $product->price * 100);
                    $totalPriceCents = $unitPriceCents * $quantity;

                    $subtotalCents += $totalPriceCents;

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => number_format($unitPriceCents / 100, 2, '.', ''),
                        'total_price' => number_format($totalPriceCents / 100, 2, '.', ''),
                    ];
                }

                $taxCents = (int) round($subtotalCents * 5 / 100);
                $discountCents = 0;
                $totalCents = $subtotalCents + $taxCents - $discountCents;

                $orderId = DB::table('orders')->insertGetId([
                    'customer_id' => $customerIds[$orderData['customer']],
                    'order_number' => $orderData['number'],
                    'order_date' => now()->subDays($orderData['days_ago'])->toDateString(),
                    'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
                    'tax_amount' => number_format($taxCents / 100, 2, '.', ''),
                    'discount_amount' => number_format($discountCents / 100, 2, '.', ''),
                    'total_amount' => number_format($totalCents / 100, 2, '.', ''),
                    'status' => $orderData['status'],
                    'notes' => 'Sample order created for Nexa Business portfolio demonstration.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($orderItems as $item) {
                    // Match the application's stock behavior:
                    // cancelled orders do not reduce available stock.
                    if ($orderData['status'] !== 'cancelled') {
                        $updated = DB::table('products')
                            ->where('id', $item['product_id'])
                            ->where('stock_quantity', '>=', $item['quantity'])
                            ->decrement('stock_quantity', $item['quantity']);

                        if (!$updated) {
                            throw new RuntimeException(
                                "Insufficient stock for product ID {$item['product_id']}."
                            );
                        }
                    }

                    DB::table('order_items')->insert([
                        'order_id' => $orderId,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['total_price'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });
    }
}
