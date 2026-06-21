<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::with('category')
                        ->where('featured', true)
                        ->where('stock', '>', 0)
                        ->limit(8)
                        ->get();
                        
        $categories = Category::withCount('products')->get();

        return view('home', compact('featured', 'categories'));
    }
}