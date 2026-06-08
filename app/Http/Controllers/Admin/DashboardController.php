<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BulkInquiry;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total');
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->where('is_active', true)->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $monthlySales = Order::selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->whereYear('created_at', now()->year)
            ->where('status', 'delivered')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $unreadMessages = ContactMessage::where('is_read', false)->count();
        $pendingInquiries = BulkInquiry::where('status', 'pending')->count();

        return Inertia::render('Admin/Dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders', 'totalRevenue',
            'totalCustomers', 'totalProducts', 'lowStockProducts', 'recentOrders',
            'monthlySales', 'unreadMessages', 'pendingInquiries'
        ));
    }
}
