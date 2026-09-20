<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.pages.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin.pages.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer',
            'old_price'   => 'nullable|integer',
            'image'       => 'required|mimes:jpeg,jpg,png,gif,webp',
            'badge_type'  => 'required|in:none,new,sale',
        ]);

        $data = [
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . time(),
            'price'          => $request->price,
            'old_price'      => $request->old_price,
            'description'    => $request->description,
            'badge_type'     => $request->badge_type,

            // Corrected: Sab checkboxes ke sath ->boolean() use kiya hai
            'is_featured'    => $request->boolean('is_featured'),
            'is_top_selling' => $request->boolean('is_top_selling'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'status'         => $request->boolean('status'),
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/product'), $imageName);
            $data['image'] = $imageName;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get();
        return view('admin.pages.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'old_price'   => 'nullable|numeric',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'badge_type'  => 'required|in:none,new,sale',
        ]);

        $data = [
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . time(),
            'price'          => $request->price,
            'old_price'      => $request->old_price,
            'description'    => $request->description,
            'badge_type'     => $request->badge_type,

            // Consistent boolean methods:
            'is_featured'    => $request->boolean('is_featured'),
            'is_top_selling' => $request->boolean('is_top_selling'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'status'         => $request->boolean('status'),
        ];

        if ($request->hasFile('image')) {
            // Purani image ko delete karna
            if ($product->image && file_exists(public_path('images/product/' . $product->image))) {
                unlink(public_path('images/product/' . $product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/product'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('images/product/' . $product->image))) {
            unlink(public_path('images/product/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

}
