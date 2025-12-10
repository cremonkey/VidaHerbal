<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\BlogPost;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products
        $featuredProducts = Product::where('is_featured', true)
            ->with('category')
            ->orderBy('sort_order')
            ->take(6)
            ->get();
        
        // Get latest blog posts
        $latestPosts = BlogPost::published()
            ->latest('published_at')
            ->take(4)
            ->get();
        
        // Get stats from settings
        $stats = Setting::whereIn('key', [
            'stats_countries_served',
            'stats_products_variety',
            'stats_annual_export',
            'stats_happy_clients'
        ])->pluck('value', 'key')->toArray();
        
        return view('home', compact('featuredProducts', 'latestPosts', 'stats'));
    }
}
