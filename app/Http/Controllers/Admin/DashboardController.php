<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Medicine;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_customers' => User::role('customer')->count(),
            'total_medicines' => Medicine::count(),
            'total_categories' => Category::count(),
            'low_stock_medicines' => Medicine::where('stock_quantity', '<=', \DB::raw('minimum_stock'))->count(),
        ];

        $recent_orders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        $recent_medicines = Medicine::with('category')
            ->latest()
            ->take(10)
            ->get();

        // Badilisha hii: rudisha view ya dashboard
        return view('admin.dashboard', compact('stats', 'recent_orders', 'recent_medicines'));
    }
}