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
        $cartItems = [];

        if ($request->user()) {
            $rawCart = Cart::where('user_id', $request->user()->id)->with('product.images')->get();
            $cartCount = $rawCart->sum('quantity');
            $wishlistCount = Wishlist::where('user_id', $request->user()->id)->count();
            $cartItems = $rawCart->map(fn ($item) => [
                'id'       => $item->id,
                'quantity' => $item->quantity,
                'price'    => $item->price,
                'product'  => $item->product ? [
                    'id'    => $item->product->id,
                    'name'  => $item->product->name,
                    'slug'  => $item->product->slug,
                    'unit'  => $item->product->unit,
                    'image' => $item->product->featured_image_url,
                ] : null,
            ])->values()->all();
        } else {
            $sessionId = $request->session()->getId();
            $rawCart = Cart::where('session_id', $sessionId)->with('product.images')->get();
            $cartCount = $rawCart->sum('quantity');
            $cartItems = $rawCart->map(fn ($item) => [
                'id'       => $item->id,
                'quantity' => $item->quantity,
                'price'    => $item->price,
                'product'  => $item->product ? [
                    'id'    => $item->product->id,
                    'name'  => $item->product->name,
                    'slug'  => $item->product->slug,
                    'unit'  => $item->product->unit,
                    'image' => $item->product->featured_image_url,
                ] : null,
            ])->values()->all();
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
            'cart_items' => $cartItems,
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
