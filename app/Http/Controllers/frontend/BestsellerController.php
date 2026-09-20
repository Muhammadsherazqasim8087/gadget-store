<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class BestsellerController extends Controller
{
    public function index(){
        $bestsellers = Product::with('category')
            ->where('status', 1)
            ->latest()
            ->paginate(6);
        return view('frontend.pages.bestseller', compact('bestsellers'));
    }
    public function error()
    {
        return view('frontend.pages.error');
    }
}
