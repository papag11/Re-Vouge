<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Re-Vouge — Luxury Thrift Store')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --cream: #F5F0E8;
            --dark: #1A1410;
            --gold: #C9A84C;
            --gold-light: #E8D5A3;
            --warm-gray: #8B7D6B;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--dark); }

        .navbar-revogue {
            background: var(--dark);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(201,168,76,0.3);
        }
        .navbar-brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--gold) !important;
            letter-spacing: 3px;
            text-decoration: none;
        }
        .navbar-brand-logo span { color: #fff; }
        .nav-link-rv {
            color: rgba(255,255,255,0.8) !important;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: color 0.3s;
        }
        .nav-link-rv:hover { color: var(--gold) !important; }
        .cart-badge {
            background: var(--gold);
            color: var(--dark);
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 20px;
        }

        /* NOTIF BADGE */
        .notif-badge {
            background: #e74c3c;
            color: #fff;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 20px;
            animation: pulse-badge 2s infinite;
        }
        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        /* DROPDOWN NOTIF */
        .notif-dropdown {
            width: 340px;
            max-height: 480px;
            overflow-y: auto;
            border-radius: 0 !important;
            border: none !important;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            padding: 0 !important;
        }
        .notif-header {
            background: var(--dark);
            color: #fff;
            padding: 0.85rem 1.25rem;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            position: sticky;
            top: 0;
        }
        .notif-section-title {
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            padding: 0.6rem 1.25rem 0.3rem;
            color: var(--warm-gray);
            background: #f9f9f9;
            border-bottom: 1px solid #eee;
        }
        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid #f0f0f0;
            text-decoration: none;
            color: var(--dark);
            transition: background 0.2s;
        }
        .notif-item:hover { background: #f9f6f0; color: var(--dark); }
        .notif-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .notif-item-title { font-size: 0.82rem; font-weight: 600; line-height: 1.3; }
        .notif-item-sub { font-size: 0.75rem; color: var(--warm-gray); margin-top: 2px; }
        .notif-empty { padding: 1.5rem; text-align: center; color: var(--warm-gray); font-size: 0.85rem; }

        /* ADMIN DROPDOWN */
        .dropdown-menu {
            border-radius: 0 !important;
            border: none !important;
        }
        .dropdown-item:hover { background: #f9f6f0; }

        /* BUTTONS */
        .btn-gold {
            background: var(--gold); color: var(--dark); border: none;
            font-weight: 600; letter-spacing: 1px; text-transform: uppercase;
            font-size: 0.8rem; padding: 0.7rem 1.8rem; transition: all 0.3s;
        }
        .btn-gold:hover { background: #b8943e; color: var(--dark); transform: translateY(-1px); }
        .btn-outline-dark-rv {
            border: 1.5px solid var(--dark); color: var(--dark); background: transparent;
            font-weight: 600; letter-spacing: 1px; text-transform: uppercase;
            font-size: 0.8rem; padding: 0.7rem 1.8rem; transition: all 0.3s;
        }
        .btn-outline-dark-rv:hover { background: var(--dark); color: var(--cream); }

        /* PRODUCT CARD */
        .product-card {
            background: #fff; border: none; border-radius: 0;
            overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; position: relative;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .product-card-img { width: 100%; height: 300px; object-fit: cover; background: #f0ebe1; }
        .product-img-placeholder {
            width: 100%; height: 300px;
            background: linear-gradient(135deg, #f0ebe1, #e8dfd0);
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem; color: var(--warm-gray);
        }
        .badge-condition {
            position: absolute; top: 12px; left: 12px;
            background: var(--dark); color: var(--gold);
            font-size: 0.65rem; letter-spacing: 1.5px; text-transform: uppercase;
            padding: 4px 10px; font-weight: 600;
        }
        .badge-discount {
            position: absolute; top: 12px; right: 12px;
            background: var(--gold); color: var(--dark);
            font-size: 0.7rem; font-weight: 700; padding: 4px 8px;
        }
        .product-brand { font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; color: var(--warm-gray); font-weight: 500; }
        .product-name { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--dark); line-height: 1.3; }
        .product-price { color: var(--dark); font-weight: 700; font-size: 1.05rem; }
        .product-original-price { color: var(--warm-gray); text-decoration: line-through; font-size: 0.85rem; }

        /* SECTION */
        .section-title { font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 900; color: var(--dark); line-height: 1.2; }
        .section-subtitle { font-size: 0.8rem; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); font-weight: 600; }
        .divider-gold { width: 60px; height: 2px; background: var(--gold); margin: 1rem 0; }

        .alert-rv { border-radius: 0; border: none; border-left: 4px solid var(--gold); background: #fff9ee; color: var(--dark); }

        /* FOOTER */
        .footer-rv { background: var(--dark); color: rgba(255,255,255,0.7); padding: 3rem 0 1.5rem; margin-top: 5rem; }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--gold); letter-spacing: 3px; }
        .footer-link { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.85rem; display: block; margin-bottom: 0.5rem; transition: color 0.3s; }
        .footer-link:hover { color: var(--gold); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 2rem; padding-top: 1.5rem; }

        /* FORM */
        .form-control-rv { border: 1.5px solid #ddd; border-radius: 0; padding: 0.75rem 1rem; font-family: 'DM Sans', sans-serif; transition: border-color 0.3s; }
        .form-control-rv:focus { border-color: var(--gold); box-shadow: none; }
        .form-label-rv { font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; font-weight: 600; color: var(--dark); }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar-revogue">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="navbar-brand-logo">Re<span>-</span>Vouge</a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('products.index') }}" class="nav-link-rv">Shop</a>
                <a href="{{ route('cara-belanja') }}" class="nav-link-rv">Cara Belanja</a>  {{-- ← tambahkan --}}

                @auth
                    {{-- CART --}}
                    <a href="{{ route('cart.index') }}" class="nav-link-rv position-relative">
                        <i class="bi bi-bag"></i>
                        @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge ms-1">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('orders.index') }}" class="nav-link-rv">Pesanan</a>

                    {{-- ADMIN MENU + NOTIFIKASI --}}
                    @if(auth()->user()->is_admin)
                    <div class="dropdown">
                        <a href="#" class="nav-link-rv dropdown-toggle" data-bs-toggle="dropdown"
                           style="color: var(--gold) !important;">
                            Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end"
                            style="background:var(--dark); min-width:180px; padding:0.5rem 0;">
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item"
                                   style="color:rgba(255,255,255,0.8); font-size:0.8rem; letter-spacing:1px; text-transform:uppercase; padding:0.6rem 1.2rem;">
                                    <i class="bi bi-speedometer2 me-2" style="color:var(--gold)"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.products.index') }}" class="dropdown-item"
                                   style="color:rgba(255,255,255,0.8); font-size:0.8rem; letter-spacing:1px; text-transform:uppercase; padding:0.6rem 1.2rem;">
                                    <i class="bi bi-box-seam me-2" style="color:var(--gold)"></i>Kelola Produk
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.orders.index') }}" class="dropdown-item"
                                   style="color:rgba(255,255,255,0.8); font-size:0.8rem; letter-spacing:1px; text-transform:uppercase; padding:0.6rem 1.2rem;">
                                    <i class="bi bi-receipt me-2" style="color:var(--gold)"></i>Kelola Pesanan
                                </a>
                            </li>
                                {{-- Tambahkan setelah menu Kelola Pesanan --}}
<li>
    <a href="{{ route('admin.brands.index') }}" class="dropdown-item"
       style="color:rgba(255,255,255,0.8); font-size:0.8rem; letter-spacing:1px; text-transform:uppercase; padding:0.6rem 1.2rem;">
        <i class="bi bi-award me-2" style="color:var(--gold)"></i>Kelola Brand
    </a>
</li>


                        </ul>
                    </div>

                    {{-- NOTIFIKASI BELL --}}
                    <div class="dropdown">
                        <a href="#" class="nav-link-rv position-relative" data-bs-toggle="dropdown"
                           id="notifToggle" style="font-size:1.1rem;">
                            <i class="bi bi-bell"></i>
                            <span class="notif-badge ms-1" id="notifCount" style="display:none;">0</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notif-dropdown" id="notifDropdown">
                            <div class="notif-header d-flex justify-content-between align-items-center">
                                <span>Notifikasi</span>
                                <span id="notifTotalBadge" style="background:#e74c3c; padding:2px 8px; font-size:0.65rem; border-radius:10px;">0</span>
                            </div>
                            <div id="notifContent">
                                <div class="notif-empty">Memuat...</div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link-rv btn btn-link p-0"
                            style="color:rgba(255,255,255,0.6)!important; font-size:0.85rem; text-transform:uppercase; letter-spacing:1px;">
                            Logout
                        </button>
                    </form>

                @else
                    <a href="{{ route('login') }}" class="nav-link-rv">Login</a>
                    <a href="{{ route('register') }}" class="btn-gold btn" style="padding:0.45rem 1.2rem; font-size:0.75rem;">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-rv">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-rv" style="border-color:#c0392b; background:#fff5f5;">{{ session('error') }}</div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="footer-rv">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="footer-brand mb-2">Re-Vouge</div>
                <p style="font-size:0.85rem; line-height:1.7;">Temukan fashion mewah dari brand ternama dunia dengan harga terjangkau. Setiap item dikurasi dengan teliti.</p>
            </div>
            <div class="col-md-2">
    <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color: var(--gold); margin-bottom: 1rem; font-weight:600;">Shop</div>
    <a href="{{ route('products.index') }}" class="footer-link">Semua Produk</a>
    <a href="{{ route('products.index', ['condition' => 'excellent']) }}" class="footer-link">Excellent</a>
    <a href="{{ route('products.index', ['condition' => 'very_good']) }}" class="footer-link">Very Good</a>
    <a href="{{ route('cara-belanja') }}" class="footer-link">Cara Belanja</a>  {{-- ← tambahkan --}}
</div>
            <div class="col-md-2">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:1rem; font-weight:600;">Akun</div>
                @auth
                    <a href="{{ route('orders.index') }}" class="footer-link">Pesanan Saya</a>
                    <a href="{{ route('cart.index') }}" class="footer-link">Keranjang</a>
                @else
                    <a href="{{ route('login') }}" class="footer-link">Login</a>
                    <a href="{{ route('register') }}" class="footer-link">Daftar</a>
                @endauth
            </div>
            <div class="col-md-4">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:1rem; font-weight:600;">Kontak</div>
                <p style="font-size:0.85rem;"><i class="bi bi-whatsapp me-2" style="color:var(--gold)"></i>+62 812 3456 7890</p>
                <p style="font-size:0.85rem;"><i class="bi bi-instagram me-2" style="color:var(--gold)"></i>@revouge.id</p>
                <p style="font-size:0.85rem;"><i class="bi bi-envelope me-2" style="color:var(--gold)"></i>hello@re-vouge.com</p>
            </div>
        </div>
        <div class="footer-bottom text-center">
            <p style="font-size:0.8rem; margin:0;">© {{ date('Y') }} Re-Vouge. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@auth
@if(auth()->user()->is_admin)
<script>
// ============================================
// RE-VOUGE ADMIN NOTIFICATION SYSTEM
// ============================================

const NOTIF_URL      = "{{ route('admin.notifications') }}";
const POLL_INTERVAL  = 30000; // 30 detik
let   lastTotal      = 0;
let   notifGranted   = false;

// Minta izin browser notification
if ('Notification' in window) {
    Notification.requestPermission().then(p => {
        notifGranted = (p === 'granted');
    });
}

// Bunyi notifikasi (Web Audio API — tanpa file eksternal)
function playNotifSound() {
    try {
        const ctx  = new (window.AudioContext || window.webkitAudioContext)();
        const osc  = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.frequency.setValueAtTime(880, ctx.currentTime);
        osc.frequency.setValueAtTime(660, ctx.currentTime + 0.1);
        gain.gain.setValueAtTime(0.3, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.4);
    } catch(e) {}
}

// Kirim browser notification
function sendBrowserNotif(title, body, url) {
    if (!notifGranted) return;
    const n = new Notification(title, {
        body,
        icon: '/favicon.ico',
        badge: '/favicon.ico',
    });
    n.onclick = () => { window.focus(); if(url) window.location.href = url; n.close(); };
    setTimeout(() => n.close(), 6000);
}

// Render isi dropdown notifikasi
function renderNotifDropdown(data) {
    const counts = data.counts;
    const total  = counts.total;

    // Update badge navbar
    const badge = document.getElementById('notifCount');
    if (total > 0) {
        badge.textContent = total > 99 ? '99+' : total;
        badge.style.display = 'inline';
    } else {
        badge.style.display = 'none';
    }
    document.getElementById('notifTotalBadge').textContent = total;

    // Deteksi notif baru → bunyi + browser notif
    if (total > lastTotal && lastTotal !== 0) {
        playNotifSound();

        if (counts.payment_proofs > 0) {
            const p = data.payment_proofs[0];
            sendBrowserNotif(
                '💳 Bukti Transfer Masuk!',
                `${p.customer} — ${p.order_number} | ${p.total}`,
                p.url
            );
        } else if (counts.new_orders > 0) {
            const o = data.new_orders[0];
            sendBrowserNotif(
                '📦 Pesanan Baru!',
                `${o.customer} — ${o.order_number} | ${o.total}`,
                o.url
            );
        }
    }
    lastTotal = total;

    // Build HTML konten dropdown
    let html = '';

    // Bukti Transfer
    if (data.payment_proofs.length > 0) {
        html += `<div class="notif-section-title">💳 Bukti Transfer (${counts.payment_proofs})</div>`;
        data.payment_proofs.forEach(p => {
            html += `
            <a href="${p.url}" class="notif-item">
                <div class="notif-icon" style="background:#fff3e0;">💳</div>
                <div>
                    <div class="notif-item-title">${p.customer} — ${p.order_number}</div>
                    <div class="notif-item-sub">${p.total} · ${p.time}</div>
                </div>
            </a>`;
        });
    }

    // Pesanan butuh konfirmasi ongkir
    if (data.new_orders.length > 0) {
        html += `<div class="notif-section-title">📦 Butuh Konfirmasi Ongkir (${counts.new_orders})</div>`;
        data.new_orders.forEach(o => {
            html += `
            <a href="${o.url}" class="notif-item">
                <div class="notif-icon" style="background:#f3e5f5;">📦</div>
                <div>
                    <div class="notif-item-title">${o.customer} — ${o.order_number}</div>
                    <div class="notif-item-sub">${o.city} · ${o.time}</div>
                </div>
            </a>`;
        });
    }

    // Stok menipis
    if (data.low_stock.length > 0) {
        html += `<div class="notif-section-title">⚠️ Stok Menipis (${counts.low_stock})</div>`;
        data.low_stock.forEach(p => {
            const color = p.stock === 0 ? '#ffebee' : '#fff8e1';
            const label = p.stock === 0 ? '🔴 HABIS' : `🟡 Sisa ${p.stock}`;
            html += `
            <a href="${p.url}" class="notif-item">
                <div class="notif-icon" style="background:${color};">🏷️</div>
                <div>
                    <div class="notif-item-title">${p.name}</div>
                    <div class="notif-item-sub">${p.brand} · ${label}</div>
                </div>
            </a>`;
        });
    }

    if (html === '') {
        html = `<div class="notif-empty">
            <div style="font-size:2rem; margin-bottom:0.5rem;">✅</div>
            Semua beres! Tidak ada notifikasi.
        </div>`;
    }

    // Tambahkan link ke halaman pesanan
    html += `<div style="padding:0.75rem 1.25rem; border-top:1px solid #eee; text-align:center;">
        <a href="{{ route('admin.orders.index') }}" style="font-size:0.78rem; color:var(--gold); text-decoration:none; font-weight:600; letter-spacing:1px; text-transform:uppercase;">
            Lihat Semua Pesanan →
        </a>
    </div>`;

    document.getElementById('notifContent').innerHTML = html;
}

// Fetch notifikasi dari server
async function fetchNotifications() {
    try {
        const res  = await fetch(NOTIF_URL);
        const data = await res.json();
        renderNotifDropdown(data);
    } catch(e) {
        console.log('Notif fetch error:', e);
    }
}

// Jalankan pertama kali + polling
fetchNotifications();
setInterval(fetchNotifications, POLL_INTERVAL);

// Refresh saat dropdown dibuka
document.getElementById('notifToggle')?.addEventListener('click', fetchNotifications);
</script>
@endif
@endauth

@stack('scripts')
</body>
</html>