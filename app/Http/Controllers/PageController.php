<?php

namespace App\Http\Controllers;

use App\Models\BulkInquiry;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('About');
    }

    public function contact(): Response
    {
        return Inertia::render('Contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($request->all());
        return back()->with('success', 'Message sent! We\'ll get back to you shortly.');
    }

    public function bulkOrder(): Response
    {
        return Inertia::render('BulkOrder');
    }

    public function sendBulkInquiry(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'products_needed' => 'required|string',
        ]);

        BulkInquiry::create($request->all());
        return back()->with('success', 'Bulk inquiry submitted! Our team will contact you within 24 hours.');
    }

    public function faq(): Response
    {
        return Inertia::render('FAQ');
    }

    public function privacy(): Response
    {
        return Inertia::render('Privacy');
    }

    public function terms(): Response
    {
        return Inertia::render('Terms');
    }

    public function orderTracking(Request $request): Response
    {
        $order = null;
        if ($request->order_number) {
            $order = \App\Models\Order::with('items')
                ->where('order_number', $request->order_number)
                ->first();
        }

        return Inertia::render('OrderTracking', compact('order'));
    }
}
