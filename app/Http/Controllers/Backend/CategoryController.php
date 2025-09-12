<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->paginate(15);
        return view('backend.categories.index', compact('categories'));
    }
    
    public function create()
    {
        return view('backend.categories.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);
        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $uploaded = $request->file('image');
            $ext = $uploaded->getClientOriginalExtension();
            $base = Str::slug($request->input('name', pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)));
            $filename = $base . '-' . uniqid() . '.' . $ext;
            $dest = public_path('category');
            if (!File::exists($dest)) { File::makeDirectory($dest, 0755, true); }
            $uploaded->move($dest, $filename);
            // store filename only
            $data['image'] = $filename;
        }
        if (!isset($data['is_active'])) { $data['is_active'] = false; }
        
        Category::create($data);
        
        return redirect()->route('backend.categories.index')
            ->with('success', 'Category created successfully.');
    }
    
    public function show(Category $category)
    {
        $category->load('products');
        return view('backend.categories.show', compact('category'));
    }
    
    public function edit(Category $category)
    {
        return view('backend.categories.edit', compact('category'));
    }
    
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);
        $data = $request->except('image');
        if (!isset($data['is_active'])) { $data['is_active'] = false; }
        if ($request->hasFile('image')) {
            $uploaded = $request->file('image');
            $ext = $uploaded->getClientOriginalExtension();
            $base = Str::slug($request->input('name', pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)));
            $filename = $base . '-' . uniqid() . '.' . $ext;
            $dest = public_path('category');
            if (!File::exists($dest)) { File::makeDirectory($dest, 0755, true); }
            $uploaded->move($dest, $filename);
            // delete old from public/category if exists
            if ($category->image && File::exists(public_path('category/' . $category->image))) {
                File::delete(public_path('category/' . $category->image));
            }
            // store filename only
            $data['image'] = $filename;
        }
        
        $category->update($data);
        
        return redirect()->route('backend.categories.index')
            ->with('success', 'Category updated successfully.');
    }
    
    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return redirect()->route('backend.categories.index')
                ->with('error', 'Cannot delete category with products.');
        }
        
        $category->delete();
        
        return redirect()->route('backend.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
