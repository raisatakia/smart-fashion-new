<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->orderBy('sort_order')->limit(6)->get();
        $featuredProducts = Product::active()->featured()->inStock()->with('category')->limit(8)->get();
        
        return view('frontend.home', compact('categories', 'featuredProducts'));
    }
}
