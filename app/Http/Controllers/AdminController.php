<?php

namespace App\Http\Controllers;

use App\Models\Abaya;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display the Alrimsh Abaya Store admin dashboard.
     */
    public function dashboard()
    {
        $totalAbayas = Abaya::count();
        $onSaleCount = Abaya::whereNotNull('sale_price')
            ->whereColumn('sale_price', '<', 'price')
            ->count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $totalRevenue = Order::where('status', '!=', 'Cancelled')->sum('total_amount');
        $totalCustomers = User::where('role', 'customer')->count();

        $recentOrders = Order::with(['abaya', 'items'])
            ->latest()
            ->take(8)
            ->get();

        $lowStockAbayas = Abaya::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalAbayas',
            'onSaleCount',
            'totalCategories',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalCustomers',
            'recentOrders',
            'lowStockAbayas'
        ));
    }
}
