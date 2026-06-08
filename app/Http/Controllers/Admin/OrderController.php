<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Order::with('user')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_email', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->withCount('items')->paginate(20)->withQueryString();
        $statuses = Order::STATUSES;
        $filters = $request->only('search', 'status');

        $statusCounts = collect(array_keys(Order::STATUSES))->mapWithKeys(function ($status) {
            return [$status => Order::where('status', $status)->count()];
        });

        return Inertia::render('Admin/Orders/Index', compact('orders', 'statuses', 'filters', 'statusCounts'));
    }

    public function show(Order $order): Response
    {
        $order->load('items.product', 'user', 'payment');
        $statuses = Order::STATUSES;
        return Inertia::render('Admin/Orders/Show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:' . implode(',', array_keys(Order::STATUSES))]);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated!');
    }
}
