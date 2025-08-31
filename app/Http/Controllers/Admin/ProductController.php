<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id', 'desc')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:products,slug',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
        ]);

        $slug = $request->slug ?: \Str::slug($request->name);

        Product::create([
            'name'        => $request->name,
            'slug'        => $slug,
            'category_id' => $request->category_id,
            'price'       => $request->price,
        ]);

        return redirect()->route('products.index')->with('success', 'Продукт создан');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
        ]);

        $slug = $request->slug ?: \Str::slug($request->name);

        $product->update([
            'name'        => $request->name,
            'slug'        => $slug,
            'category_id' => $request->category_id,
            'price'       => $request->price,
        ]);

        return redirect()->route('products.index')->with('success', 'Продукт обновлён');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Продукт удалён');
    }
}
