<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index(Request $request)
{
    $query = Product::with('category', 'images', 'brandRelation')
                    ->where('stock', '>', 0);

    if ($request->category) {
        $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
    }
    if ($request->brand) {
        $query->whereHas('brandRelation', fn($q) => $q->where('slug', $request->brand));
    }
    if ($request->condition) {
        $query->where('condition', $request->condition);
    }
    if ($request->min_price) {
        $query->where('price', '>=', $request->min_price);
    }
    if ($request->max_price) {
        $query->where('price', '<=', $request->max_price);
    }
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('brand', 'like', '%' . $request->search . '%');
        });
    }

    $sort = $request->sort ?? 'latest';
    match ($sort) {
        'price_asc'  => $query->orderBy('price', 'asc'),
        'price_desc' => $query->orderBy('price', 'desc'),
        'discount'   => $query->orderByRaw('(original_price - price) DESC'),
        default      => $query->latest(),
    };

    $products   = $query->paginate(12)->withQueryString();
    $categories = Category::all();

    // Brand dari DB bukan dari kolom brand
    $brands = \App\Models\Brand::orderBy('name')->get();

    $sizes = Product::where('stock', '>', 0)
                    ->whereNotNull('size')
                    ->distinct()
                    ->orderByRaw("FIELD(size, 'XS','S','M','L','XL','XXL') ASC, size ASC")
                    ->pluck('size');


    return view('products.index', compact('products', 'categories', 'brands', 'sizes'));
}

    public function show(string $slug)
{
    $product = Product::with('category', 'images')->where('slug', $slug)->firstOrFail();

    $related = Product::with('images')
                      ->where('category_id', $product->category_id)
                      ->where('id', '!=', $product->id)
                      ->where('stock', '>', 0)
                      ->take(4)
                      ->get();

    return view('products.show', compact('product', 'related'));
}
}