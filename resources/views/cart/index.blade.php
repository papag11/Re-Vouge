@extends('layouts.app')
@section('title', 'Keranjang — Re-Vouge')
@section('content')
<div class="container py-5">
    <h2 class="section-title mb-2">Keranjang Belanja</h2>
    <div class="divider-gold mb-4"></div>

    @if($cartItems->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:5rem; margin-bottom:1rem;">🛍️</div>
            <h4 style="font-family: 'Playfair Display', serif;">Keranjang masih kosong</h4>
            <p style="color: var(--warm-gray);">Yuk temukan item mewah favoritmu!</p>
            <a href="{{ route('products.index') }}" class="btn btn-gold mt-3">Mulai Belanja</a>
        </div>
    @else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($cartItems as $item)
            <div class="d-flex gap-3 mb-3" style="background:#fff; padding:1.25rem; border: 1px solid #eee;">
                <div style="width:80px; height:80px; background: linear-gradient(135deg,#f0ebe1,#e8dfd0); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.5rem; color:var(--warm-gray);">
                    @if($item->product->image)
                        <img src="{{ $item->product->image_url }}" style="width:100%; height:100%; object-fit:cover;" alt="">
                    @else
                        <i class="bi bi-bag-heart"></i>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <div class="product-brand">{{ $item->product->brand }}</div>
                    <div class="product-name">{{ $item->product->name }}</div>
                    <div class="product-price">Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                </div>
                <div class="d-flex flex-column align-items-end justify-content-between">
                    <form method="POST" action="{{ route('cart.remove', $item) }}">
                        @csrf @method('DELETE')
                        <button class="btn" style="color: var(--warm-gray); padding:0; font-size:1.2rem;"><i class="bi bi-x"></i></button>
                    </form>
                    <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center gap-2">
                        @csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control form-control-rv text-center" style="width:70px; padding: 0.3rem;">
                        <button type="submit" class="btn" style="background:var(--dark); color:var(--gold); padding:0.3rem 0.6rem; border-radius:0; font-size:0.75rem;">OK</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        <div class="col-lg-4">
            <div style="background:#fff; padding:1.5rem; border: 1px solid #eee;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">Ringkasan Pesanan</div>
                @foreach($cartItems as $item)
                <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem;">
                    <span style="color: var(--warm-gray);">{{ Str::limit($item->product->name, 25) }} x{{ $item->quantity }}</span>
                    <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
                @endforeach
                <hr style="border-color:#eee;">
                <div class="d-flex justify-content-between mb-3">
                    <strong style="font-size:1rem;">Total</strong>
                    <strong style="font-size:1.1rem; color: var(--dark);">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <a href="{{ route('checkout') }}" class="btn btn-gold w-100">Checkout Sekarang</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-dark-rv w-100 mt-2">Lanjut Belanja</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection