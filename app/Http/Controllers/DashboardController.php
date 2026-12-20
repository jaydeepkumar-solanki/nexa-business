<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();

        $totalCustomers = Customer::count();

        $totalOrders = Order::count();

        return view('dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalOrders'
        ));
    }
}
