<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with('category', 'images', 'brandRelation')->latest();

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    if ($request->size) {
        $query->where('size', $request->size);
    }
    if ($request->condition) {
        $query->where('condition', $request->condition);
    }

    $products = $query->paginate(15)->withQueryString();
    return view('admin.products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        $brands     = Brand::orderBy('name')->get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'brand_id'       => 'required|exists:brands,id',
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'condition'      => 'required|in:good,very_good,excellent',
            'size'           => 'nullable|string|max:20',
            'images.*'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3048',
        ]);

        // Isi kolom brand (string) dari relasi brand
        $brand = Brand::find($data['brand_id']);
        $data['brand'] = $brand->name;
        $data['slug']  = Str::slug($data['name']) . '-' . Str::random(5);
        $data['is_featured'] = $request->has('is_featured');
        unset($data['images']);

        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path,
                    'order'      => $i,
                ]);
            }
            $product->update(['image' => $product->images()->first()?->image]);
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands     = Brand::orderBy('name')->get();
        $product->load('images', 'brandRelation');
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'brand_id'       => 'required|exists:brands,id',
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'condition'      => 'required|in:good,very_good,excellent',
            'size'           => 'nullable|string|max:20',
            'images.*'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3048',
        ]);

        $brand = Brand::find($data['brand_id']);
        $data['brand']       = $brand->name;
        $data['is_featured'] = $request->has('is_featured');
        unset($data['images']);

        $product->update($data);

        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = ProductImage::find($imageId);
                if ($img && $img->product_id === $product->id) {
                    Storage::disk('public')->delete($img->image);
                    $img->delete();
                }
            }
        }

        if ($request->hasFile('images')) {
            $lastOrder = $product->images()->max('order') ?? -1;
            foreach ($request->file('images') as $i => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path,
                    'order'      => $lastOrder + $i + 1,
                ]);
            }
        }

        $firstImage = $product->images()->orderBy('order')->first();
        $product->update(['image' => $firstImage?->image]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $product->delete();
        return back()->with('success', 'Produk dihapus!');
    }
}