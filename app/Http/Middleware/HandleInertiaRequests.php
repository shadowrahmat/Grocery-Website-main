<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use App\Models\BulkInquiry;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $cartCount = 0;
        $wishlistCount = 0;

        if ($request->user()) {
            $cartCount = Cart::where('user_id', $request->user()->id)->sum('quantity');
            $wishlistCount = Wishlist::where('user_id', $request->user()->id)->count();
        } else {
            $sessionId = $request->session()->getId();
            $cartCount = Cart::where('session_id', $sessionId)->sum('quantity');
        }

        $adminAlerts = null;
        if ($request->user()?->role === 'admin') {
            $adminAlerts = [
                'pending_orders' => Order::where('status', 'pending')->count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
                'pending_inquiries' => BulkInquiry::where('status', 'pending')->count(),
            ];
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->role,
                    'avatar_url' => $request->user()->avatar_url,
                ] : null,
            ],
            'cart_count' => $cartCount,
            'wishlist_count' => $wishlistCount,
            'admin_alerts' => $adminAlerts,
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'info' => $request->session()->get('info'),
            ],
            'app_name' => config('app.name'),
        ];
    }
}
