<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured   = Product::where('is_featured', true)
                              ->where('stock', '>', 0)
                              ->take(8)
                              ->get();
        $categories = Category::withCount('products')->get();
        $latest     = Product::latest()->take(8)->get();

        return view('home', compact('featured', 'categories', 'latest'));
    }

    public function caraBelanja()
    {
        return view('cara-belanja');
    }
}