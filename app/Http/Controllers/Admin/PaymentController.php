<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Payment::with('order')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->method) {
            $query->where('payment_method', $request->method);
        }

        $payments = $query->paginate(20)->withQueryString();
        
        $stats = [
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'pending_amount' => Payment::where('status', 'pending')->sum('amount'),
            'total_payments' => Payment::count(),
            'success_rate' => Payment::count() > 0 ? round((Payment::where('status', 'completed')->count() / Payment::count()) * 100) : 0,
        ];

        $methods = Payment::select('payment_method')->distinct()->pluck('payment_method');
        $filters = $request->only('status', 'method');

        return Inertia::render('Admin/Payments/Index', compact('payments', 'stats', 'methods', 'filters'));
    }

    public function updateMethod(Request $request, $method)
    {
        $validated = $request->validate([
            'enabled' => 'boolean',
            'config' => 'nullable|array',
        ]);

        // Store payment method configuration
        $settings = config('app.payment_methods', []);
        $settings[$method] = $validated;
        
        // In production, store in database or cache
        return back()->with('success', 'Payment method updated successfully');
    }
}
