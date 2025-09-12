<?php

namespace App\Http\Controllers\Api\Frontend;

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
        $categories = Category::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'slug', 'description', 'image']);

        $payload = $categories->map(function ($category) {
            $imageUrl = $this->resolveCategoryImageUrl($category);
            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'image' => $category->image,
                'image_url' => $imageUrl,
            ];
        });

        return response()->json($payload);
    }

    public function show($id)
    {
        $category = Category::where('is_active', true)->findOrFail($id);

        return response()->json([
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'is_active' => $category->is_active,
            'image' => $category->image,
            'image_url' => $this->resolveCategoryImageUrl($category),
        ]);
    }

    private function resolveCategoryImageUrl(Category $category): ?string
    {
        $image = $category->image;
        // If explicit http(s)
        if ($image && Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }
        // If points to storage path
        if ($image && Str::startsWith($image, ['categories/', 'products/', 'public/'])) {
            return Storage::url($image);
        }
        // If stored as filename only, prefer public/category first for immediate visibility
        if ($image && !Str::contains($image, '/')) {
            $publicPath = public_path('category/' . $image);
            if (File::exists($publicPath)) {
                return asset('category/' . $image);
            }
            $storageCandidate = 'categories/' . $image;
            if (Storage::disk('public')->exists($storageCandidate)) {
                return Storage::url($storageCandidate);
            }
        }
        // Fallback: try by slug with common extensions in public/category
        $candidates = array_map(function ($ext) use ($category) {
            return $category->slug . '.' . $ext;
        }, ['jpg', 'jpeg', 'png', 'webp']);
        foreach ($candidates as $file) {
            if (File::exists(public_path('category/' . $file))) {
                return asset('category/' . $file);
            }
        }
        return null;
    }
}
