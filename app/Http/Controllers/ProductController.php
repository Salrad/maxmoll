<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Admin
    public function index()
    {
        $products = Product::with('category')->orderBy('id','desc')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'price'=>'required|numeric',
            'category_id'=>'required|exists:categories,id'
        ]);

        $data = $request->only(['name','price','description','category_id','slug']);
        $data['slug'] = $data['slug'] ?: \Str::slug($data['name']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products','public');
        }
        Product::create($data);
        return redirect()->route('products.index')->with('success','Продукт создан');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'price'=>'required|numeric',
            'category_id'=>'required|exists:categories,id'
        ]);

        $data = $request->only(['name','price','description','category_id','slug']);
        $data['slug'] = $data['slug'] ?: \Str::slug($data['name']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products','public');
        }
        $product->update($data);
        return redirect()->route('products.index')->with('success','Продукт обновлён');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success','Продукт удалён');
    }

    // Frontend show
    public function show($slug)
    {
        $product = Product::where('slug',$slug)->with('category')->firstOrFail();
        return view('frontend.product', compact('product'));
    }
}
