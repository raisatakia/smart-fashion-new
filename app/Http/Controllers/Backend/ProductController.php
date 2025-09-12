<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(15);
        return view('backend.products.index', compact('products'));
    }
    
    public function create()
    {
        $categories = Category::active()->get();
        return view('backend.products.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);
        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $uploaded = $request->file('image');
            $ext = $uploaded->getClientOriginalExtension();
            $base = Str::slug($request->input('name', pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)));
            $filename = $base . '-' . uniqid() . '.' . $ext;
            $dest = public_path('product');
            if (!File::exists($dest)) { File::makeDirectory($dest, 0755, true); }
            $uploaded->move($dest, $filename);
            // store filename only for simplicity
            $data['images'] = [$filename];
        }
        
        Product::create($data);
        
        return redirect()->route('backend.products.index')
            ->with('success', 'Product created successfully.');
    }
    
    public function show(Product $product)
    {
        $product->load('category');
        return view('backend.products.show', compact('product'));
    }
    
    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        return view('backend.products.edit', compact('product', 'categories'));
    }
    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);
        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $uploaded = $request->file('image');
            $ext = $uploaded->getClientOriginalExtension();
            $base = Str::slug($request->input('name', pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)));
            $filename = $base . '-' . uniqid() . '.' . $ext;
            $dest = public_path('product');
            if (!File::exists($dest)) { File::makeDirectory($dest, 0755, true); }
            $uploaded->move($dest, $filename);
            $existing = is_array($product->images) ? $product->images : [];
            array_unshift($existing, $filename);
            $data['images'] = $existing;
        }
        
        $product->update($data);
        
        return redirect()->route('backend.products.index')
            ->with('success', 'Product updated successfully.');
    }
    
    public function destroy(Product $product)
    {
        $product->delete();
        
        return redirect()->route('backend.products.index')
            ->with('success', 'Product deleted successfully.');
    }
    
    public function uploadImages(Request $request, Product $product)
    {
        // This would handle image uploads
        return response()->json(['message' => 'Images uploaded successfully']);
    }
}
