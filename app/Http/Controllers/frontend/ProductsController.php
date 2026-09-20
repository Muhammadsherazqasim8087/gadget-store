<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductsController extends Controller
{
    /**
     * Single Product Detail Page Show karne ke liye
     */
    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        return view('frontend.pages.single', compact('product'));
    }

    /**
     * Category wise products show karne ke liye
     */
    public function category($slug)
    {
        // Slug ke zariye Category find karein
        $category = Category::where('slug', $slug)->firstOrFail();

        // Specific category ke products pagination ke saath get karein
        $products = Product::where('category_id', $category->id)->paginate(12);

        // Sidebar ke liye saari categories bhi pass karein
        $categories = Category::withCount('products')->get();

        // Category Blade view return karein
        return view('frontend.pages.catg', compact('category', 'products', 'categories'));
    }
}
