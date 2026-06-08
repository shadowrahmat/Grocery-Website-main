<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Product::with(['category', 'images'])
            ->where('is_active', true);

        if ($request->category) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        $sortBy = $request->sort ?? 'latest';
        match ($sortBy) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            'rating' => $query->orderByDesc('rating'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        $selectedCategory = $request->category
            ? Category::where('slug', $request->category)->first()
            : null;

        return Inertia::render('Shop', compact('products', 'categories', 'selectedCategory'));
    }

    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $products = Product::with('images')
            ->where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', '%' . $q . '%')
                      ->orWhere('description', 'like', '%' . $q . '%');
            })
            ->orderByDesc('is_featured')
            ->limit(8)
            ->get(['id', 'name', 'slug', 'price', 'sale_price']);

        return response()->json($products->map(fn ($p) => [
            'id'    => $p->id,
            'name'  => $p->name,
            'slug'  => $p->slug,
            'price' => $p->sale_price ?? $p->price,
            'image' => $p->featured_image_url,
        ]));
    }

    public function show(string $slug): Response
    {
        $product = Product::with(['category', 'images', 'reviews.user'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Product::with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        $isWishlisted = false;
        if (auth()->check()) {
            $isWishlisted = $product->wishlists()
                ->where('user_id', auth()->id())
                ->exists();
        }

        return Inertia::render('ProductDetail', compact('product', 'related', 'isWishlisted'));
    }
}
