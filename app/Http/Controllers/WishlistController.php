<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    public function index(): Response
    {
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with('product.images', 'product.category')
            ->latest()
            ->get();

        return Inertia::render('Wishlist', compact('wishlistItems'));
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $existing = Wishlist::where([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ])->first();

        if ($existing) {
            $existing->delete();
            $message = 'Removed from wishlist.';
            $wishlisted = false;
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
            ]);
            $message = 'Added to wishlist!';
            $wishlisted = true;
        }

        return back()->with(['success' => $message, 'wishlisted' => $wishlisted]);
    }

    public function remove(Wishlist $wishlist)
    {
        $wishlist->delete();
        return back()->with('success', 'Removed from wishlist.');
    }
}
