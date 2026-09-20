<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category; // 1. Category Model Import Karein

class HomeController extends Controller
{
    public function products()
    {
        // 1. Main Products Dynamic Fetching
        $products = Product::with('category')->latest()->take(8)->get();
        $newArrivals = Product::with('category')->latest()->take(8)->get();
        $featuredProducts = Product::with('category')->where('is_featured', 1)->take(8)->get();
        $topSellingProducts = Product::with('category')->latest()->take(8)->get();

        // 2. Carousel Banner / Special Offer Product
        $specialOfferProduct = Product::latest()->first();

        // 3. Mini Product Carousel List
        $miniProducts = Product::with('category')->inRandomOrder()->take(6)->get();

        return view('frontend.home', compact(
            'products',
            'newArrivals',
            'featuredProducts',
            'topSellingProducts',
            'specialOfferProduct',
            'miniProducts'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $categoryId = $request->input('category_id');

        // 1. Sidebar ke liye Categories fetch karein (Product count ke sath)
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('status', 1);
        }])->get();

        // 2. Base Search Query
        $productsQuery = Product::with('category')->where('status', 1);

        // Keyword search (Product Name ya Description)
        if (!empty($query)) {
            $productsQuery->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%");
            });
        }

        // Category filter
        if (!empty($categoryId)) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->latest()->paginate(9)->withQueryString();

        // 3. Shop Sidebar variables
        $maxPrice = Product::max('price') ?? 1000;
        $featuredProducts = Product::where('status', 1)->latest()->take(3)->get();

        // 4. Compact mein tamam required variables pass karein
        return view('frontend.pages.shop', compact(
            'products',
            'categories',
            'maxPrice',
            'featuredProducts',
            'query'
        ));
    }
}
