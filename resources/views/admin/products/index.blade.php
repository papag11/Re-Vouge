@extends('layouts.app')
@section('title', 'Kelola Produk — Admin')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title">Produk</h2>
            <div class="divider-gold"></div>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-gold">+ Tambah Produk</a>
    </div>

    {{-- Tambahkan sebelum tabel --}}
<div style="background:#fff; padding:1rem 1.5rem; border:1px solid #eee; margin-bottom:1rem; display:flex; gap:1rem; flex-wrap:wrap; align-items:center;">
    <form method="GET" action="{{ route('admin.products.index') }}"
          class="d-flex gap-2 flex-wrap align-items-center w-100">

        <input type="text" name="search" class="form-control form-control-rv"
            style="max-width:220px; padding:0.4rem 0.8rem;"
            placeholder="Cari produk..." value="{{ request('search') }}">

        <select name="size" class="form-control form-control-rv" style="max-width:120px; padding:0.4rem 0.8rem;">
            <option value="">Semua Size</option>
            @foreach(['XS','S','M','L','XL','XXL'] as $s)
                <option value="{{ $s }}" {{ request('size') == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>

        <select name="condition" class="form-control form-control-rv" style="max-width:160px; padding:0.4rem 0.8rem;">
            <option value="">Semua Kondisi</option>
            <option value="excellent" {{ request('condition') == 'excellent' ? 'selected' : '' }}>Excellent</option>
            <option value="very_good" {{ request('condition') == 'very_good' ? 'selected' : '' }}>Very Good</option>
            <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Good</option>
        </select>

        <button type="submit" class="btn btn-gold" style="padding:0.4rem 1.2rem; font-size:0.8rem;">Filter</button>

        @if(request()->hasAny(['search','size','condition']))
        <a href="{{ route('admin.products.index') }}"
           style="font-size:0.78rem; color:#c0392b; text-decoration:none; font-weight:600;">✕ Reset</a>
        @endif
    </form>
</div>
    <div style="background:#fff; border:1px solid #eee; overflow:hidden;">
        <table class="table table-hover mb-0">
            <thead style="background:var(--dark); color:#fff;">
                <tr>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600;">Produk</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600;">Brand</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600;">Harga</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600;">Stok</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600;">Kondisi</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td style="padding:1rem;">
                        <div style="font-weight:600; font-size:0.9rem;">{{ Str::limit($product->name, 40) }}</div>
                        <div style="font-size:0.75rem; color:var(--warm-gray);">{{ $product->category->name }}</div>
                    </td>
                    <td style="padding:1rem; font-size:0.85rem;">{{ $product->brand }}</td>
                    <td style="padding:1rem; font-weight:700; font-size:0.9rem;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td style="padding:1rem;">
                        <span style="background: {{ $product->stock == 0 ? '#c0392b' : ($product->stock <= 2 ? '#f39c12' : '#27ae60') }}; color:#fff; padding:2px 10px; font-size:0.75rem; font-weight:700;">{{ $product->stock }}</span>
                    </td>
                    <td style="padding:1rem; font-size:0.8rem; text-transform:uppercase; letter-spacing:1px; color:var(--warm-gray);">{{ str_replace('_',' ',$product->condition) }}</td>
                    <td style="padding:1rem;">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn" style="background:var(--dark); color:var(--gold); padding:0.3rem 0.8rem; font-size:0.75rem; border-radius:0;">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn" style="background:#c0392b; color:#fff; padding:0.3rem 0.8rem; font-size:0.75rem; border-radius:0;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection