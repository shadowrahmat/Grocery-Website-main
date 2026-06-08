<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function index(Request $request): Response
    {
        $cartItems = $this->getCart($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
        $deliveryCharge = $subtotal > 500 ? 0 : 60;
        $discount = 0;
        $couponCode = $request->session()->get('coupon_code');

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon?->is_valid) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $total = $subtotal + $deliveryCharge - $discount;
        $addresses = auth()->check()
            ? auth()->user()->addresses()->get()
            : collect();

        return Inertia::render('Checkout', compact(
            'cartItems', 'subtotal', 'deliveryCharge', 'discount', 'total', 'couponCode', 'addresses'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'payment_method' => 'required|in:cod,bkash,nagad',
        ]);

        $cartItems = $this->getCart($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
        $deliveryCharge = $subtotal > 500 ? 0 : 60;
        $discount = 0;
        $couponCode = $request->session()->get('coupon_code');

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon?->is_valid) {
                $discount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
            }
        }

        $total = $subtotal + $deliveryCharge - $discount;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'shipping_address' => $request->address,
            'shipping_city' => $request->city,
            'shipping_state' => $request->state,
            'shipping_postal_code' => $request->postal_code,
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'delivery_charge' => $deliveryCharge,
            'total' => $total,
            'coupon_code' => $couponCode,
            'notes' => $request->notes,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_image' => $item->product->featured_image,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->price * $item->quantity,
            ]);
        }

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'amount' => $total,
            'status' => $request->payment_method === 'cod' ? 'pending' : 'initiated',
        ]);

        // Clear cart
        $cartItems->each->delete();
        $request->session()->forget('coupon_code');

        return redirect()->route('order.success', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }

    public function success(string $orderNumber): Response
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();
        return Inertia::render('OrderSuccess', compact('order'));
    }

    private function getCart(Request $request)
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->with('product')->get();
        }
        return Cart::where('session_id', $request->session()->getId())->with('product')->get();
    }
}
