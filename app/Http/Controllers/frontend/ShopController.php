<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // 1. Dynamic Categories with Active Product Count
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('status', 1);
        }])->get();

        // 2. Base Query
        $query = Product::with('category')->where('status', 1);

        // 3. Category Filter
        if ($request->has('category') && !empty($request->category)) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // 4. Price Filter
        if ($request->has('price_range') && !empty($request->price_range)) {
            $query->where('price', '<=', $request->price_range);
        }

        // 5. Search Keyword Filter
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }

        // 6. Sorting Filter
        if ($request->has('sort') && !empty($request->sort)) {
            switch ($request->sort) {
                case 'low-high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'high-low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newness':
                    $query->latest();
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        // Results with Pagination & Max Price calculation
        $products = $query->paginate(9)->withQueryString();
        $maxPrice = Product::max('price') ?? 1000;

        // Dynamic Featured Products Sidebar Widget
        $featuredProducts = Product::where('status', 1)->latest()->take(3)->get();

        return view('frontend.pages.shop', compact('products', 'categories', 'maxPrice', 'featuredProducts'));
    }
}
