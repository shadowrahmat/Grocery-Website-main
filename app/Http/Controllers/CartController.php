<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    private function getCartQuery(Request $request)
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id());
        }
        return Cart::where('session_id', $request->session()->getId());
    }

    public function index(Request $request): Response
    {
        $cartItems = $this->getCartQuery($request)
            ->with('product.images')
            ->get();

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

        return Inertia::render('Cart', compact(
            'cartItems', 'subtotal', 'deliveryCharge', 'discount', 'total', 'couponCode'
        ));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        $conditions = auth()->check()
            ? ['user_id' => auth()->id(), 'product_id' => $product->id]
            : ['session_id' => $request->session()->getId(), 'product_id' => $product->id];

        $existing = Cart::where($conditions)->first();

        if ($existing) {
            $existing->increment('quantity', $request->quantity);
        } else {
            Cart::create(array_merge($conditions, [
                'price' => $product->current_price,
                'quantity' => $request->quantity,
            ]));
        }

        return back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated!');
    }

    public function remove(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Item removed from cart!');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon || !$coupon->is_valid) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $request->session()->put('coupon_code', $coupon->code);
        return back()->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon(Request $request)
    {
        $request->session()->forget('coupon_code');
        return back()->with('success', 'Coupon removed.');
    }
}
