@extends('layouts.app')
@section('title', 'Shop — Re-Vouge')
@section('content')
<div class="container py-5">
    <div class="row">
        <!-- FILTER SIDEBAR -->
        <div class="col-lg-3 mb-4">
            <form method="GET" action="{{ route('products.index') }}">
                <div style="background:#fff; padding: 1.5rem; border: 1px solid #eee;">
                    <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">Filter</div>

                    <div class="mb-3">
                        <input type="text" name="search" class="form-control form-control-rv" placeholder="Cari brand, nama..." value="{{ request('search') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-rv">Kategori</label>
                        <select name="category" class="form-control form-control-rv">
                            <option value="">Semua</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
    <label class="form-label-rv">Brand</label>
    <select name="brand" class="form-control form-control-rv">
        <option value="">Semua Brand</option>
        @foreach($brands as $brand)
            <option value="{{ $brand->slug }}"
                {{ request('brand') == $brand->slug ? 'selected' : '' }}>
                {{ $brand->name }}
            </option>
        @endforeach
    </select>
</div>

                    <div class="mb-3">
                        <label class="form-label-rv">Kondisi</label>
                        <select name="condition" class="form-control form-control-rv">
                            <option value="">Semua</option>
                            <option value="excellent" {{ request('condition') == 'excellent' ? 'selected' : '' }}>Excellent</option>
                            <option value="very_good" {{ request('condition') == 'very_good' ? 'selected' : '' }}>Very Good</option>
                            <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Good</option>
                        </select>
                    </div>



                    {{-- Tambahkan setelah filter kondisi --}}
@if($sizes->isNotEmpty())
<div class="mb-3">
    <label class="form-label-rv">Ukuran</label>

    {{-- Tampilan tombol ukuran --}}
    <div class="d-flex flex-wrap gap-2 mt-1">
        <a href="{{ request()->fullUrlWithQuery(['size' => '']) }}"
           style="
               padding:0.3rem 0.7rem;
               border:1.5px solid {{ !request('size') ? 'var(--dark)' : '#ddd' }};
               background:{{ !request('size') ? 'var(--dark)' : '#fff' }};
               color:{{ !request('size') ? '#fff' : 'var(--warm-gray)' }};
               font-size:0.75rem;
               font-weight:600;
               text-decoration:none;
               letter-spacing:1px;
               transition:all 0.2s;
           ">
            Semua
        </a>
        @foreach($sizes as $size)
        <a href="{{ request()->fullUrlWithQuery(['size' => $size]) }}"
           style="
               padding:0.3rem 0.7rem;
               border:1.5px solid {{ request('size') == $size ? 'var(--dark)' : '#ddd' }};
               background:{{ request('size') == $size ? 'var(--dark)' : '#fff' }};
               color:{{ request('size') == $size ? '#fff' : 'var(--warm-gray)' }};
               font-size:0.75rem;
               font-weight:600;
               text-decoration:none;
               letter-spacing:1px;
               transition:all 0.2s;
           ">
            {{ $size }}
        </a>
        @endforeach
    </div>
</div>
@endif

                    <div class="mb-3">
                        <label class="form-label-rv">Harga Min (Rp)</label>
                        <input type="number" name="min_price" class="form-control form-control-rv" value="{{ request('min_price') }}" placeholder="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-rv">Harga Max (Rp)</label>
                        <input type="number" name="max_price" class="form-control form-control-rv" value="{{ request('max_price') }}" placeholder="10000000">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-rv">Urutkan</label>
                        <select name="sort" class="form-control form-control-rv">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                            <option value="discount" {{ request('sort') == 'discount' ? 'selected' : '' }}>Diskon Terbesar</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-gold w-100">Terapkan Filter</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark-rv w-100 mt-2">Reset</a>
                </div>
            </form>
        </div>

        <!-- PRODUCTS GRID -->
        <div class="col-lg-9">
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title" style="font-size:2rem;">Shop</h2>
        <p style="font-size:0.85rem; color:var(--warm-gray);">
            {{ $products->total() }} produk ditemukan
            @if(request('size'))
                <span style="background:var(--dark); color:var(--gold); padding:2px 8px; font-size:0.72rem; font-weight:700; letter-spacing:1px; margin-left:0.5rem;">
                    Size: {{ request('size') }}
                </span>
            @endif
            @if(request('brand'))
                <span style="background:var(--dark); color:var(--gold); padding:2px 8px; font-size:0.72rem; font-weight:700; letter-spacing:1px; margin-left:0.5rem;">
                    {{ request('brand') }}
                </span>
            @endif
            @if(request('condition'))
                <span style="background:var(--dark); color:var(--gold); padding:2px 8px; font-size:0.72rem; font-weight:700; letter-spacing:1px; margin-left:0.5rem;">
                    {{ str_replace('_', ' ', request('condition')) }}
                </span>
            @endif
        </p>
    </div>
    @if(request()->hasAny(['size','brand','condition','min_price','max_price','search','category']))
    <a href="{{ route('products.index') }}"
       style="font-size:0.75rem; color:#c0392b; text-decoration:none; font-weight:600; letter-spacing:1px; text-transform:uppercase; border:1.5px solid #c0392b; padding:0.3rem 0.8rem;">
        ✕ Reset Filter
    </a>
    @endif
</div>

            @if($products->isEmpty())
                <div class="text-center py-5">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🔍</div>
                    <h4 style="font-family: 'Playfair Display', serif;">Produk tidak ditemukan</h4>
                    <p style="color: var(--warm-gray);">Coba ubah filter pencarian Anda</p>
                </div>
            @else
            <div class="row g-3">
                @foreach($products as $product)
                <div class="col-6 col-md-4">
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

            <div class="mt-4">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection