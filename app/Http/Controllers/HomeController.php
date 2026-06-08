<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $featuredProducts = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->limit(8)
            ->get();

        $popularProducts = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where('is_bestseller', true)
            ->orderByDesc('rating')
            ->limit(8)
            ->get();

        $newProducts = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where('is_new', true)
            ->latest()
            ->limit(8)
            ->get();

        $reviews = Review::with('user')
            ->where('is_approved', true)
            ->latest()
            ->limit(6)
            ->get();

        $banners = Banner::where('is_active', true)
            ->where('position', 'hero')
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Home', compact(
            'categories',
            'featuredProducts',
            'popularProducts',
            'newProducts',
            'reviews',
            'banners'
        ));
    }
}
