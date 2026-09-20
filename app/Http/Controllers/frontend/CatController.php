<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CatController extends Controller
{
    public function show($slug)
    {
        // Slug ke zariye Category search karein
        $category = Category::where('slug', $slug)->firstOrFail();

        // Us category ke sare products pagination ke saath get karein
        $products = Product::where('category_id', $category->id)->paginate(12);

        // Sidebar ke liye saari categories bhi pass karein taake navbar update rahe
        $categories = Category::withCount('products')->get();

        // Single Category Blade view return karein
        return view('frontend.pages.catg', compact('category', 'products', 'categories'));
    }
}
