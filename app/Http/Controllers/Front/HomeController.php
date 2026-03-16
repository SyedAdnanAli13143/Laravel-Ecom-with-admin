<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featuredCategories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $newArrivals = Product::where('is_active', true)
            ->where('is_new_arrival', true)
            ->with('primaryImage')
            ->latest()
            ->limit(8)
            ->get();

        $bestSellers = Product::where('is_active', true)
            ->where('is_bestseller', true)
            ->with('primaryImage')
            ->latest()
            ->limit(8)
            ->get();

        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->with('primaryImage')
            ->latest()
            ->limit(4)
            ->get();

        return view('front.home', compact(
            'sliders',
            'featuredCategories',
            'newArrivals',
            'bestSellers',
            'featuredProducts'
        ));
    }
}
