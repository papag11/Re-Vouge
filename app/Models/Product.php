<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'brand', 'description',
        'price', 'original_price', 'stock', 'condition', 'size',
        'image', 'is_featured'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brandRelation()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $first = $this->images->first();
        if ($first) return $first->url;
        if ($this->image) return asset('storage/' . $this->image);
        return asset('images/no-image.png');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->primary_image_url;
    }

    public function getDiscountPercentAttribute()
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return round((($this->original_price - $this->price) / $this->original_price) * 100);
        }
        return 0;
    }

    // Nama brand — dari relasi brand atau kolom brand lama
    public function getBrandNameAttribute(): string
    {
        return $this->brandRelation?->name ?? $this->brand ?? '-';
    }
}