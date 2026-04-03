@extends('layouts.app')
@section('title', $product->name . ' — Re-Vouge')
@push('styles')
<style>
.gallery-main {
    width: 100%;
    height: 500px;
    object-fit: cover;
    background: #f0ebe1;
    display: block;
}
.gallery-placeholder {
    width: 100%;
    height: 500px;
    background: linear-gradient(135deg, #f0ebe1, #e8dfd0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 5rem;
    color: var(--warm-gray);
}
.gallery-wrapper {
    position: relative;
    overflow: hidden;
    background: #f0ebe1;
}
.gallery-slides {
    display: flex;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}
.gallery-slide {
    min-width: 100%;
}
.gallery-slide img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    display: block;
}
.gallery-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(26,20,16,0.7);
    color: var(--gold);
    border: none;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    font-size: 1.1rem;
    transition: background 0.3s;
}
.gallery-btn:hover { background: var(--dark); }
.gallery-btn-prev { left: 12px; }
.gallery-btn-next { right: 12px; }
.gallery-dots {
    position: absolute;
    bottom: 12px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
    z-index: 10;
}
.gallery-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
    border: none;
    transition: background 0.3s, transform 0.3s;
}
.gallery-dot.active {
    background: var(--gold);
    transform: scale(1.3);
}
.gallery-counter {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(26,20,16,0.7);
    color: #fff;
    font-size: 0.75rem;
    padding: 4px 10px;
    font-weight: 600;
    letter-spacing: 1px;
    z-index: 10;
}
</style>
@endpush
@section('content')
<div class="container py-5">
    {{-- BREADCRUMB --}}
    <nav style="font-size:0.8rem; color:var(--warm-gray); margin-bottom:2rem;">
        <a href="{{ route('home') }}" style="color:var(--warm-gray); text-decoration:none;">Home</a> &rsaquo;
        <a href="{{ route('products.index') }}" style="color:var(--warm-gray); text-decoration:none;">Shop</a> &rsaquo;
        {{ $product->name }}
    </nav>

    <div class="row g-5">
        {{-- GALLERY --}}
        <div class="col-md-6">
            @if($product->images->isNotEmpty())
            <div class="gallery-wrapper" id="gallery">
                {{-- Counter --}}
                @if($product->images->count() > 1)
                <div class="gallery-counter">
                    <span id="currentSlide">1</span> / {{ $product->images->count() }}
                </div>
                @endif

                {{-- Slides --}}
                <div class="gallery-slides" id="gallerySlides">
                    @foreach($product->images as $img)
                    <div class="gallery-slide">
                        <img src="{{ $img->url }}" alt="{{ $product->name }}"
                             onclick="openLightbox('{{ $img->url }}')">
                    </div>
                    @endforeach
                </div>

                {{-- Nav buttons --}}
                @if($product->images->count() > 1)
                <button class="gallery-btn gallery-btn-prev" onclick="slideGallery(-1)">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="gallery-btn gallery-btn-next" onclick="slideGallery(1)">
                    <i class="bi bi-chevron-right"></i>
                </button>

                {{-- Dots --}}
                <div class="gallery-dots" id="galleryDots">
                    @foreach($product->images as $i => $img)
                    <button class="gallery-dot {{ $i === 0 ? 'active' : '' }}"
                            onclick="goToSlide({{ $i }})"></button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Swipe hint --}}
            @if($product->images->count() > 1)
            <div style="text-align:center; font-size:0.72rem; color:var(--warm-gray); margin-top:0.5rem; letter-spacing:1px;">
                ← Geser atau klik panah untuk lihat foto lain →
            </div>
            @endif

            @else
            <div class="gallery-placeholder">
                <i class="bi bi-bag-heart"></i>
            </div>
            @endif
        </div>

        {{-- DETAIL PRODUK --}}
        <div class="col-md-6">
            <p class="product-brand" style="font-size:0.8rem; letter-spacing:3px; margin-bottom:0.5rem;">
                {{ $product->brand }}
            </p>
            <h1 style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:900; margin-bottom:1rem;">
                {{ $product->name }}
            </h1>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="font-size:1.8rem; font-weight:700; color:var(--dark);">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>
                @if($product->original_price)
                <div>
                    <div class="product-original-price">
                        Rp {{ number_format($product->original_price, 0, ',', '.') }}
                    </div>
                    @if($product->discount_percent > 0)
                    <span style="background:var(--gold); color:var(--dark); font-size:0.7rem; font-weight:700; padding:2px 8px;">
                        -{{ $product->discount_percent }}%
                    </span>
                    @endif
                </div>
                @endif
            </div>

            <div class="mb-4 d-flex gap-2 flex-wrap">
                <span style="background:var(--dark); color:var(--gold); font-size:0.7rem; letter-spacing:1.5px; text-transform:uppercase; padding:5px 12px; font-weight:600;">
                    {{ str_replace('_', ' ', $product->condition) }}
                </span>
                @if($product->size)
                <span style="border:1.5px solid var(--dark); font-size:0.75rem; letter-spacing:1px; padding:4px 12px; font-weight:600;">
                    Size: {{ $product->size }}
                </span>
                @endif
                <span style="border:1.5px solid #ddd; font-size:0.75rem; padding:4px 12px; color:var(--warm-gray);">
                    {{ $product->category->name }}
                </span>
            </div>

            <div class="mb-4" style="padding:1rem; background:#f5f0e8; border-left:3px solid var(--gold);">
                <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:0.5rem;">Stok</div>
                @if($product->stock > 0)
                    <div style="color:#27ae60; font-weight:600;">✓ Tersedia ({{ $product->stock }} item)</div>
                @else
                    <div style="color:#c0392b; font-weight:600;">✗ Habis</div>
                @endif
            </div>

            <div class="mb-4">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:0.75rem;">Deskripsi</div>
                <p style="color:var(--warm-gray); line-height:1.8; font-size:0.95rem;">
                    {{ $product->description }}
                </p>
            </div>

            @if($product->stock > 0)
                @auth
                <form method="POST" action="{{ route('cart.add', $product) }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn btn-gold w-100" style="padding:1rem; font-size:0.9rem;">
                        <i class="bi bi-bag-plus me-2"></i>Tambah ke Keranjang
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="btn btn-gold w-100 mb-3" style="padding:1rem; font-size:0.9rem;">
                    Login untuk Membeli
                </a>
                @endauth
            @else
                <button class="btn w-100 mb-3"
                    style="padding:1rem; background:#eee; color:#999; cursor:not-allowed; font-size:0.9rem;">
                    Stok Habis
                </button>
            @endif

            <div class="d-flex gap-3" style="font-size:0.8rem; color:var(--warm-gray); margin-top:1rem;">
                <span><i class="bi bi-shield-check me-1" style="color:var(--gold)"></i>100% Authentic</span>
                <span><i class="bi bi-truck me-1" style="color:var(--gold)"></i>Via JNT Express</span>
            </div>
        </div>
    </div>

    {{-- PRODUK TERKAIT --}}
    @if($related->isNotEmpty())
    <div class="mt-5 pt-5" style="border-top:1px solid #eee;">
        <h3 class="section-title mb-4" style="font-size:1.8rem;">Produk Serupa</h3>
        <div class="row g-3">
            @foreach($related as $item)
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <a href="{{ route('products.show', $item->slug) }}">
                        @if($item->images->isNotEmpty())
                            <img src="{{ $item->images->first()->url }}"
                                 class="product-card-img" alt="{{ $item->name }}">
                        @elseif($item->image)
                            <img src="{{ $item->image_url }}"
                                 class="product-card-img" alt="{{ $item->name }}">
                        @else
                            <div class="product-img-placeholder" style="height:200px;">
                                <i class="bi bi-bag-heart"></i>
                            </div>
                        @endif
                    </a>
                    <div class="p-3">
                        <div class="product-brand mb-1">{{ $item->brand }}</div>
                        <div class="product-name mb-1" style="font-size:0.9rem;">
                            {{ Str::limit($item->name, 35) }}
                        </div>
                        <div class="product-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- LIGHTBOX --}}
<div id="lightbox" onclick="closeLightbox()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.92); z-index:9999; align-items:center; justify-content:center; cursor:zoom-out;">
    <img id="lightboxImg" src="" style="max-width:92vw; max-height:92vh; object-fit:contain;">
    <button onclick="closeLightbox()"
            style="position:absolute; top:20px; right:20px; background:none; border:none; color:#fff; font-size:2rem; cursor:pointer; line-height:1;">
        ×
    </button>
</div>

@push('scripts')
<script>
// ── GALLERY SLIDER ──────────────────────────────
let currentSlide = 0;
const totalSlides = {{ $product->images->count() }};

function updateGallery() {
    document.getElementById('gallerySlides').style.transform =
        `translateX(-${currentSlide * 100}%)`;

    // Update counter
    const counter = document.getElementById('currentSlide');
    if (counter) counter.textContent = currentSlide + 1;

    // Update dots
    document.querySelectorAll('.gallery-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === currentSlide);
    });
}

function slideGallery(dir) {
    currentSlide = (currentSlide + dir + totalSlides) % totalSlides;
    updateGallery();
}

function goToSlide(index) {
    currentSlide = index;
    updateGallery();
}

// Touch/swipe support
@if($product->images->count() > 1)
let touchStartX = 0;
const gallery = document.getElementById('gallery');
if (gallery) {
    gallery.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; });
    gallery.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) slideGallery(diff > 0 ? 1 : -1);
    });
}
@endif

// ── LIGHTBOX ────────────────────────────────────
function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    const lb = document.getElementById('lightbox');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowRight') slideGallery(1);
    if (e.key === 'ArrowLeft') slideGallery(-1);
});
</script>
@endpush
@endsection