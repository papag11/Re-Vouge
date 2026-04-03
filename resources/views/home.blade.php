@extends('layouts.app')
@section('title', 'Re-Vouge — Luxury Thrift Store')
@push('styles')
<style>
.hero {
    background: var(--dark);
    min-height: 90vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600') center/cover;
    opacity: 0.15;
}
.hero-content { position: relative; z-index: 1; }
.hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(3rem, 8vw, 6rem);
    font-weight: 900;
    color: #fff;
    line-height: 1;
    letter-spacing: -1px;
}
.hero-title span { color: var(--gold); }
.hero-sub {
    font-size: 0.85rem;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 600;
}
.category-card {
    background: #fff;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s;
    cursor: pointer;
    text-decoration: none;
    display: block;
    color: var(--dark);
    border: 1px solid #eee;
}
.category-card:hover { background: var(--dark); color: var(--gold); border-color: var(--dark); transform: translateY(-3px); }
.category-icon { font-size: 2rem; margin-bottom: 0.75rem; }
.category-name { font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 600; }
.category-count { font-size: 0.75rem; color: var(--warm-gray); }
.category-card:hover .category-count { color: rgba(255,255,255,0.6); }
.marquee-strip {
    background: var(--gold);
    padding: 0.75rem 0;
    overflow: hidden;
    white-space: nowrap;
}
.marquee-content {
    display: inline-block;
    animation: marquee 20s linear infinite;
    font-size: 0.75rem;
    letter-spacing: 3px;
    text-transform: uppercase;
    font-weight: 700;
    color: var(--dark);
}
@keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
</style>
@endpush
@section('content')
<!-- HERO -->
<section class="hero">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <p class="hero-sub mb-4">Luxury Thrift — Since 2024</p>
                <h1 class="hero-title mb-4">Fashion <span>Mewah,</span><br>Harga <span>Terjangkau.</span></h1>
                <p style="color: rgba(255,255,255,0.7); font-size: 1.1rem; max-width: 500px; margin-bottom: 2.5rem; line-height: 1.8;">
                    Koleksi thrift eksklusif dari brand-brand ternama dunia. Dikurasi, diverifikasi, dan siap menjadi milikmu.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('products.index') }}" class="btn btn-gold">Belanja Sekarang</a>
                    <a href="{{ route('products.index', ['condition' => 'excellent']) }}" class="btn" style="background: transparent; border: 1.5px solid rgba(255,255,255,0.4); color: #fff; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; padding: 0.7rem 1.8rem;">Kondisi Excellent</a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div><div style="font-size:1.8rem; font-weight:900; color: var(--gold);">500+</div><div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.5);">Produk</div></div>
                    <div style="width:1px; background: rgba(255,255,255,0.2)"></div>
                    <div><div style="font-size:1.8rem; font-weight:900; color: var(--gold);">50+</div><div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.5);">Brand</div></div>
                    <div style="width:1px; background: rgba(255,255,255,0.2)"></div>
                    <div><div style="font-size:1.8rem; font-weight:900; color: var(--gold);">1K+</div><div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.5);">Pelanggan</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MARQUEE -->
<div class="marquee-strip">
    <div class="marquee-content">
        ✦ GUCCI &nbsp;&nbsp;&nbsp; ✦ LOUIS VUITTON &nbsp;&nbsp;&nbsp; ✦ PRADA &nbsp;&nbsp;&nbsp; ✦ BALENCIAGA &nbsp;&nbsp;&nbsp; ✦ CHANEL &nbsp;&nbsp;&nbsp; ✦ DIOR &nbsp;&nbsp;&nbsp; ✦ VERSACE &nbsp;&nbsp;&nbsp; ✦ BURBERRY &nbsp;&nbsp;&nbsp; ✦ GUCCI &nbsp;&nbsp;&nbsp; ✦ LOUIS VUITTON &nbsp;&nbsp;&nbsp; ✦ PRADA &nbsp;&nbsp;&nbsp; ✦ BALENCIAGA &nbsp;&nbsp;&nbsp; ✦ CHANEL &nbsp;&nbsp;&nbsp; ✦ DIOR &nbsp;&nbsp;&nbsp; ✦ VERSACE &nbsp;&nbsp;&nbsp; ✦ BURBERRY &nbsp;&nbsp;&nbsp;
    </div>
</div>

<!-- CATEGORIES -->
<section class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Temukan Pilihan</p>
            <h2 class="section-title">Kategori</h2>
            <div class="divider-gold mx-auto"></div>
        </div>
        <div class="row g-3">
            @php $icons = ['tops' => '👕', 'bottoms' => '👖', 'outerwear' => '🧥', 'shoes' => '👟', 'bags' => '👜', 'accessories' => '💍']; @endphp
            @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-card">
                    <div class="category-icon">{{ $icons[$category->slug] ?? '🏷️' }}</div>
                    <div class="category-name">{{ $category->name }}</div>
                    <div class="category-count">{{ $category->products_count }} item</div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="py-5" style="background: #fff;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <p class="section-subtitle">Pilihan Terbaik</p>
                <h2 class="section-title">Featured Items</h2>
                <div class="divider-gold"></div>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark-rv d-none d-md-block">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @foreach($featured as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <span class="badge-condition">{{ str_replace('_', ' ', $product->condition) }}</span>
                    @if($product->discount_percent > 0)
                        <span class="badge-discount">-{{ $product->discount_percent }}%</span>
                    @endif
                    <a href="{{ route('products.show', $product->slug) }}">
                        @if($product->image)
                            <img src="{{ $product->image_url }}" class="product-card-img" alt="{{ $product->name }}">
                        @else
                            <div class="product-img-placeholder"><i class="bi bi-bag-heart"></i></div>
                        @endif
                    </a>
                    <div class="p-3">
                        <div class="product-brand mb-1">{{ $product->brand }}</div>
                        <a href="{{ route('products.show', $product->slug) }}" style="text-decoration:none;">
                            <div class="product-name mb-2">{{ Str::limit($product->name, 40) }}</div>
                        </a>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                @if($product->original_price)
                                    <div class="product-original-price">Rp {{ number_format($product->original_price, 0, ',', '.') }}</div>
                                @endif
                            </div>
                            @auth
                            <form method="POST" action="{{ route('cart.add', $product) }}">
                                @csrf
                                <button class="btn" style="background: var(--dark); color: var(--gold); padding: 0.4rem 0.7rem; border-radius:0;">
                                    <i class="bi bi-bag-plus"></i>
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}" class="btn" style="background: var(--dark); color: var(--gold); padding: 0.4rem 0.7rem; border-radius:0;">
                                <i class="bi bi-bag-plus"></i>
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- LATEST PRODUCTS -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Baru Masuk</p>
            <h2 class="section-title">Produk Terbaru</h2>
            <div class="divider-gold mx-auto"></div>
        </div>
        <div class="row g-3">
            @foreach($latest as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <span class="badge-condition">{{ str_replace('_', ' ', $product->condition) }}</span>
                    <a href="{{ route('products.show', $product->slug) }}">
                        <div class="product-img-placeholder"><i class="bi bi-bag-heart"></i></div>
                    </a>
                    <div class="p-3">
                        <div class="product-brand mb-1">{{ $product->brand }}</div>
                        <a href="{{ route('products.show', $product->slug) }}" style="text-decoration:none;">
                            <div class="product-name mb-2">{{ Str::limit($product->name, 40) }}</div>
                        </a>
                        <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-gold">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<!-- WHY US -->
<section class="py-5" style="background: var(--dark); color: #fff;">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Kenapa Re-Vouge?</p>
            <h2 class="section-title" style="color:#fff;">Kepercayaan adalah <span style="color:var(--gold)">Segalanya</span></h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;">✓</div>
                <h5 style="font-family: 'Playfair Display', serif; color: #fff;">100% Authentic</h5>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Setiap item diverifikasi keasliannya sebelum dijual.</p>
            </div>
            <div class="col-md-3">
                <div style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;">🔍</div>
                <h5 style="font-family: 'Playfair Display', serif; color: #fff;">Dikurasi Ketat</h5>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Hanya item kondisi baik-sangat baik yang masuk koleksi.</p>
            </div>
            <div class="col-md-3">
                <div style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;">💰</div>
                <h5 style="font-family: 'Playfair Display', serif; color: #fff;">Harga Terbaik</h5>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Hemat hingga 80% dari harga retail original.</p>
            </div>
            <div class="col-md-3">
                <div style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;">📦</div>
                <h5 style="font-family: 'Playfair Display', serif; color: #fff;">Pengiriman Aman</h5>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Dikemas rapi dan aman ke seluruh Indonesia.</p>
            </div>
        </div>
    </div>
</section>
@endsection