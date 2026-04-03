@extends('layouts.app')
@section('title', 'Admin Dashboard — Re-Vouge')
@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="section-subtitle">Panel Admin</p>
            <h2 class="section-title">Dashboard</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark-rv">
                <i class="bi bi-box-seam me-1"></i>Kelola Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark-rv">
                <i class="bi bi-receipt me-1"></i>Kelola Pesanan
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>
    </div>

    {{-- STATS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.orders.index') }}" style="text-decoration:none;">
                <div style="background:#fff; padding:1.5rem; border:1px solid #eee; text-align:center; transition:border-color 0.3s;" onmouseover="this.style.borderColor='var(--gold)'" onmouseout="this.style.borderColor='#eee'">
                    <div style="font-size:2rem; margin-bottom:0.5rem;">📦</div>
                    <div style="font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:700;">{{ $totalOrders }}</div>
                    <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--warm-gray); font-weight:600;">Total Pesanan</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <div style="background:#fff; padding:1.5rem; border:1px solid #eee; text-align:center;">
                <div style="font-size:2rem; margin-bottom:0.5rem;">💰</div>
                <div style="font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--warm-gray); font-weight:600;">Revenue</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.products.index') }}" style="text-decoration:none;">
                <div style="background:#fff; padding:1.5rem; border:1px solid #eee; text-align:center; transition:border-color 0.3s;" onmouseover="this.style.borderColor='var(--gold)'" onmouseout="this.style.borderColor='#eee'">
                    <div style="font-size:2rem; margin-bottom:0.5rem;">🏷️</div>
                    <div style="font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:700;">{{ $totalProducts }}</div>
                    <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--warm-gray); font-weight:600;">Total Produk</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <div style="background:#fff; padding:1.5rem; border:1px solid #eee; text-align:center;">
                <div style="font-size:2rem; margin-bottom:0.5rem;">👤</div>
                <div style="font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:700;">{{ $totalUsers }}</div>
                <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--warm-gray); font-weight:600;">Total User</div>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI DASHBOARD --}}
    @if($notifications['counts']['total'] > 0)
    <div style="margin-bottom:2rem;">
        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1rem; display:flex; align-items:center; gap:0.75rem;">
            <span style="background:#e74c3c; color:#fff; padding:3px 10px; font-size:0.7rem; border-radius:10px; animation:pulse-badge 2s infinite;">
                {{ $notifications['counts']['total'] }} Perlu Perhatian
            </span>
            Notifikasi Aktif
        </div>
        <div class="row g-3">
            {{-- Bukti Transfer --}}
            @if($notifications['counts']['payment_proofs'] > 0)
            <div class="col-md-4">
                <div style="background:#fff; border:1px solid #f0d080; border-left:4px solid #d35400; padding:1.25rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                        <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:700;">💳 Bukti Transfer</div>
                        <span style="background:#d35400; color:#fff; padding:2px 10px; font-size:0.7rem; font-weight:700; border-radius:10px;">
                            {{ $notifications['counts']['payment_proofs'] }}
                        </span>
                    </div>
                    @foreach($notifications['payment_proofs'] as $p)
                    <a href="{{ $p['url'] }}" style="display:block; text-decoration:none; color:var(--dark); padding:0.5rem 0; border-bottom:1px solid #f5f5f5;">
                        <div style="font-weight:600; font-size:0.85rem;">{{ $p['customer'] }}</div>
                        <div style="font-size:0.75rem; color:var(--warm-gray);">{{ $p['order_number'] }} · {{ $p['total'] }}</div>
                    </a>
                    @endforeach
                    <a href="{{ route('admin.orders.index') }}" style="display:block; text-align:center; margin-top:0.75rem; font-size:0.75rem; color:#d35400; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
                        Konfirmasi Sekarang →
                    </a>
                </div>
            </div>
            @endif

            {{-- Konfirmasi Ongkir --}}
            @if($notifications['counts']['new_orders'] > 0)
            <div class="col-md-4">
                <div style="background:#fff; border:1px solid #d7bde2; border-left:4px solid #8e44ad; padding:1.25rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                        <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:700;">📦 Konfirmasi Ongkir</div>
                        <span style="background:#8e44ad; color:#fff; padding:2px 10px; font-size:0.7rem; font-weight:700; border-radius:10px;">
                            {{ $notifications['counts']['new_orders'] }}
                        </span>
                    </div>
                    @foreach($notifications['new_orders'] as $o)
                    <a href="{{ $o['url'] }}" style="display:block; text-decoration:none; color:var(--dark); padding:0.5rem 0; border-bottom:1px solid #f5f5f5;">
                        <div style="font-weight:600; font-size:0.85rem;">{{ $o['customer'] }}</div>
                        <div style="font-size:0.75rem; color:var(--warm-gray);">{{ $o['order_number'] }} · {{ $o['city'] }}</div>
                    </a>
                    @endforeach
                    <a href="{{ route('admin.orders.index') }}" style="display:block; text-align:center; margin-top:0.75rem; font-size:0.75rem; color:#8e44ad; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
                        Cek Ongkir Sekarang →
                    </a>
                </div>
            </div>
            @endif

            {{-- Stok Menipis --}}
            @if($notifications['counts']['low_stock'] > 0)
            <div class="col-md-4">
                <div style="background:#fff; border:1px solid #fad7a0; border-left:4px solid #f39c12; padding:1.25rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                        <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:700;">⚠️ Stok Menipis</div>
                        <span style="background:#f39c12; color:#fff; padding:2px 10px; font-size:0.7rem; font-weight:700; border-radius:10px;">
                            {{ $notifications['counts']['low_stock'] }}
                        </span>
                    </div>
                    @foreach($notifications['low_stock'] as $p)
                    <a href="{{ $p['url'] }}" style="display:block; text-decoration:none; color:var(--dark); padding:0.5rem 0; border-bottom:1px solid #f5f5f5;">
                        <div style="font-weight:600; font-size:0.85rem;">{{ Str::limit($p['name'], 28) }}</div>
                        <div style="font-size:0.75rem; color:{{ $p['stock'] == 0 ? '#c0392b' : '#f39c12' }}; font-weight:600;">
                            {{ $p['stock'] == 0 ? '🔴 HABIS' : '🟡 Sisa ' . $p['stock'] }} · {{ $p['brand'] }}
                        </div>
                    </a>
                    @endforeach
                    <a href="{{ route('admin.products.index') }}" style="display:block; text-align:center; margin-top:0.75rem; font-size:0.75rem; color:#f39c12; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
                        Update Stok →
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- QUICK NAV --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <a href="{{ route('admin.products.index') }}" style="text-decoration:none;">
                <div style="background:var(--dark); padding:1.5rem; display:flex; align-items:center; gap:1rem; transition:opacity 0.3s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                    <div style="font-size:2rem;">🏷️</div>
                    <div>
                        <div style="color:var(--gold); font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; font-weight:700;">Manajemen</div>
                        <div style="color:#fff; font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700;">Kelola Produk</div>
                        <div style="color:rgba(255,255,255,0.5); font-size:0.8rem;">Tambah, edit, hapus →</div>
                    </div>
                </div>
            </a>
        </div>
        {{-- Tambahkan col baru di row quick nav --}}
<div class="col-md-4">
    <a href="{{ route('admin.brands.index') }}" style="text-decoration:none;">
        <div style="background:var(--dark); padding:1.5rem; display:flex; align-items:center; gap:1rem; transition:opacity 0.3s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
            <div style="font-size:2rem;">🏷️</div>
            <div>
                <div style="color:var(--gold); font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; font-weight:700;">Manajemen</div>
                <div style="color:#fff; font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700;">Kelola Brand</div>
                <div style="color:rgba(255,255,255,0.5); font-size:0.8rem;">Tambah, edit brand →</div>
            </div>
        </div>
    </a>
</div>


        <div class="col-md-4">
            <a href="{{ route('admin.orders.index') }}" style="text-decoration:none;">
                <div style="background:var(--dark); padding:1.5rem; display:flex; align-items:center; gap:1rem; transition:opacity 0.3s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                    <div style="font-size:2rem;">📦</div>
                    <div>
                        <div style="color:var(--gold); font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; font-weight:700;">Manajemen</div>
                        <div style="color:#fff; font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700;">Kelola Pesanan</div>
                        <div style="color:rgba(255,255,255,0.5); font-size:0.8rem;">Update status →</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.products.create') }}" style="text-decoration:none;">
                <div style="background:var(--gold); padding:1.5rem; display:flex; align-items:center; gap:1rem; transition:opacity 0.3s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                    <div style="font-size:2rem;">➕</div>
                    <div>
                        <div style="color:var(--dark); font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; font-weight:700;">Aksi Cepat</div>
                        <div style="color:var(--dark); font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700;">Tambah Produk</div>
                        <div style="color:rgba(0,0,0,0.5); font-size:0.8rem;">Upload produk baru →</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- TABEL PESANAN TERBARU + STOK --}}
    <div class="row g-4">
        <div class="col-md-7">
            <div style="background:#fff; padding:1.5rem; border:1px solid #eee;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center;">
                    Pesanan Terbaru
                    <a href="{{ route('admin.orders.index') }}" style="font-size:0.7rem; color:var(--gold); text-decoration:none;">Lihat Semua →</a>
                </div>
                @forelse($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" style="text-decoration:none; display:block;">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #eee; transition:background 0.2s; padding:0.3rem 0.5rem; margin:0 -0.5rem;" onmouseover="this.style.background='#f9f6f0'" onmouseout="this.style.background='transparent'">
                        <div>
                            <div style="font-weight:600; font-size:0.9rem; color:var(--dark);">{{ $order->order_number }}</div>
                            <div style="color:var(--warm-gray); font-size:0.8rem;">{{ $order->user->name }}</div>
                        </div>
                        <div class="text-end">
                            <div style="font-weight:700; font-size:0.9rem; color:var(--dark);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                            @php $sc = ['waiting_shipping_confirmation'=>'#8e44ad','waiting_payment_confirmation'=>'#d35400','pending'=>'#f39c12','processing'=>'#3498db','shipped'=>'#16a085','delivered'=>'#27ae60','cancelled'=>'#c0392b']; @endphp
                            <span style="background:{{ $sc[$order->status] ?? '#999' }}; color:#fff; font-size:0.65rem; letter-spacing:1px; text-transform:uppercase; padding:2px 8px;">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </div>
                </a>
                @empty
                <p style="color:var(--warm-gray); font-size:0.9rem; text-align:center; padding:1rem 0;">Belum ada pesanan.</p>
                @endforelse
            </div>
        </div>
        <div class="col-md-5">
            <div style="background:#fff; padding:1.5rem; border:1px solid #eee;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center;">
                    Stok Menipis
                    <a href="{{ route('admin.products.index') }}" style="font-size:0.7rem; color:var(--gold); text-decoration:none;">Kelola →</a>
                </div>
                @forelse($lowStock as $product)
                <a href="{{ route('admin.products.edit', $product) }}" style="text-decoration:none; display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem; padding-bottom:0.75rem; border-bottom:1px solid #eee; color:var(--dark);">
                    <div style="font-size:0.85rem; font-weight:500;">{{ Str::limit($product->name, 28) }}</div>
                    <span style="background:{{ $product->stock == 0 ? '#c0392b' : '#f39c12' }}; color:#fff; padding:2px 10px; font-size:0.7rem; font-weight:700;">
                        {{ $product->stock == 0 ? 'HABIS' : $product->stock }}
                    </span>
                </a>
                @empty
                <p style="color:#27ae60; font-size:0.85rem; text-align:center;">✓ Semua stok aman.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection