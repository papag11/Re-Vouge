@extends('layouts.app')
@section('title', 'Cara Belanja — Re-Vouge')
@push('styles')
<style>
.cb-hero {
    background: var(--dark);
    padding: 5rem 0 4rem;
    position: relative;
    overflow: hidden;
}
.cb-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 70% 50%, rgba(201,168,76,0.12) 0%, transparent 70%);
}
.cb-hero-content { position: relative; z-index: 1; }

.step-card {
    background: #fff;
    padding: 2rem;
    border: 1px solid #eee;
    position: relative;
    transition: transform 0.3s, box-shadow 0.3s;
}
.step-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.08);
    border-color: var(--gold);
}
.step-number {
    position: absolute;
    top: -18px;
    left: 2rem;
    background: var(--gold);
    color: var(--dark);
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 900;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.step-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}
.step-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 0.75rem;
}
.step-desc {
    color: var(--warm-gray);
    font-size: 0.9rem;
    line-height: 1.8;
}
.step-detail {
    margin-top: 1rem;
    padding: 0.75rem 1rem;
    background: var(--cream);
    border-left: 3px solid var(--gold);
    font-size: 0.82rem;
    color: var(--dark);
    line-height: 1.7;
}
.step-connector {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 0;
    color: var(--gold);
    font-size: 1.5rem;
}
.faq-item {
    background: #fff;
    border: 1px solid #eee;
    margin-bottom: 0.75rem;
    overflow: hidden;
    transition: border-color 0.3s;
}
.faq-item:hover { border-color: var(--gold); }
.faq-question {
    padding: 1.25rem 1.5rem;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    user-select: none;
}
.faq-answer {
    padding: 0 1.5rem 1.25rem;
    color: var(--warm-gray);
    font-size: 0.9rem;
    line-height: 1.8;
    display: none;
}
.faq-answer.open { display: block; }
.info-box {
    background: var(--dark);
    padding: 2.5rem;
    color: #fff;
    text-align: center;
}
.condition-badge {
    display: inline-block;
    padding: 0.4rem 1rem;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin: 0.25rem;
}
</style>
@endpush
@section('content')

{{-- HERO --}}
<section class="cb-hero">
    <div class="container cb-hero-content">
        <div class="text-center">
            <p class="section-subtitle mb-3">Panduan Lengkap</p>
            <h1 class="section-title" style="color:#fff; font-size: clamp(2rem,5vw,3.5rem);">
                Cara Belanja di <span style="color:var(--gold)">Re-Vouge</span>
            </h1>
            <p style="color:rgba(255,255,255,0.65); max-width:550px; margin:1.5rem auto 0; font-size:0.95rem; line-height:1.8;">
                Belanja produk luxury thrifting aman, mudah, dan terpercaya. Ikuti langkah berikut untuk pengalaman belanja terbaik.
            </p>
        </div>
    </div>
</section>

{{-- ALUR CEPAT --}}
<section style="background: var(--gold); padding: 1.25rem 0;">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap"
             style="font-size:0.78rem; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:var(--dark);">
            <span>📱 Pilih Produk</span>
            <span style="opacity:0.4;">→</span>
            <span>🛒 Tambah Keranjang</span>
            <span style="opacity:0.4;">→</span>
            <span>📋 Checkout</span>
            <span style="opacity:0.4;">→</span>
            <span>📞 Konfirmasi Ongkir</span>
            <span style="opacity:0.4;">→</span>
            <span>💳 Transfer</span>
            <span style="opacity:0.4;">→</span>
            <span>📦 Terima Paket</span>
        </div>
    </div>
</section>

{{-- LANGKAH LENGKAP --}}
<section class="py-5 mt-3">
    <div class="container" style="max-width:900px;">
        <div class="text-center mb-5">
            <p class="section-subtitle">Step by Step</p>
            <h2 class="section-title">Langkah Pembelian</h2>
            <div class="divider-gold mx-auto"></div>
        </div>

        {{-- STEP 1 --}}
        <div class="step-card mb-5">
            <div class="step-number">1</div>
            <div class="step-icon">🔍</div>
            <div class="step-title">Temukan Produk yang Kamu Suka</div>
            <div class="step-desc">
                Jelajahi koleksi Re-Vouge di halaman <a href="{{ route('products.index') }}" style="color:var(--gold); font-weight:600;">Shop</a>.
                Gunakan filter untuk memudahkan pencarian berdasarkan kategori, brand, kondisi, ukuran, dan harga.
            </div>
            <div class="step-detail">
                💡 <strong>Tips:</strong> Setiap produk mencantumkan kondisi barang secara jujur:
                <div class="mt-2">
                    <span class="condition-badge" style="background:var(--dark); color:var(--gold);">Excellent</span> — Hampir seperti baru, tidak ada cacat berarti<br>
                    <span class="condition-badge" style="background:var(--dark); color:var(--gold);">Very Good</span> — Bekas pakai minimal, sangat terawat<br>
                    <span class="condition-badge" style="background:var(--dark); color:var(--gold);">Good</span> — Ada tanda pemakaian wajar, masih layak pakai
                </div>
            </div>
        </div>

        <div class="step-connector">↓</div>

        {{-- STEP 2 --}}
        <div class="step-card mb-5">
            <div class="step-number">2</div>
            <div class="step-icon">🛒</div>
            <div class="step-title">Tambahkan ke Keranjang & Checkout</div>
            <div class="step-desc">
                Klik tombol keranjang pada produk yang diinginkan, lalu buka halaman keranjang dan klik <strong>Checkout</strong>.
                Isi data pengiriman dengan lengkap dan benar.
            </div>
            <div class="step-detail">
                📋 <strong>Data yang perlu diisi saat checkout:</strong><br>
                • Alamat lengkap (jalan, nomor, RT/RW, kelurahan)<br>
                • Kota / Kabupaten & Provinsi<br>
                • Nomor WhatsApp aktif <span style="color:#c0392b;">*wajib</span> — untuk konfirmasi ongkir<br>
                • Metode pembayaran (Transfer Bank / COD)<br>
                • Catatan tambahan (opsional)
            </div>
        </div>

        <div class="step-connector">↓</div>

        {{-- STEP 3 --}}
        <div class="step-card mb-5">
            <div class="step-number">3</div>
            <div class="step-icon">📞</div>
            <div class="step-title">Tunggu Konfirmasi Ongkir via WhatsApp</div>
            <div class="step-desc">
                Setelah pesanan masuk, tim Re-Vouge akan menghitung ongkos kirim ke alamat kamu
                dan menghubungi via <strong>WhatsApp</strong> dengan rincian total yang harus dibayar.
            </div>
            <div class="step-detail">
                🚚 <strong>Info Pengiriman:</strong><br>
                • Ekspedisi yang digunakan: <strong>JNT Express</strong><br>
                • Estimasi proses pengiriman: <strong>1×24 jam</strong> setelah pembayaran dikonfirmasi<br>
                • Harga ongkir tergantung berat barang & lokasi tujuan<br>
                • Kamu bisa cek estimasi ongkir di
                <a href="https://www.jet.co.id" target="_blank" style="color:var(--gold); font-weight:600;">website JNT</a>
            </div>
        </div>

        <div class="step-connector">↓</div>

        {{-- STEP 4 --}}
        <div class="step-card mb-5">
            <div class="step-number">4</div>
            <div class="step-icon">💳</div>
            <div class="step-title">Lakukan Pembayaran</div>
            <div class="step-desc">
                Transfer total pembayaran (harga barang + ongkir) ke rekening Re-Vouge,
                lalu upload bukti transfer di halaman detail pesanan kamu.
            </div>
            <div class="step-detail">
                🏦 <strong>Rekening Pembayaran:</strong><br>
                Bank &nbsp;&nbsp;&nbsp;&nbsp;: <strong>{{ config('app.store.bank_name') }}</strong><br>
                No. Rek : <strong>{{ config('app.store.bank_number') }}</strong><br>
                A/N &nbsp;&nbsp;&nbsp;&nbsp;: <strong>{{ config('app.store.bank_holder') }}</strong><br><br>
                📸 <strong>Cara upload bukti transfer:</strong><br>
                Buka <a href="{{ route('orders.index') }}" style="color:var(--gold); font-weight:600;">Pesanan Saya</a>
                → Klik Detail → Scroll ke bawah → Upload foto bukti transfer
            </div>
        </div>

        <div class="step-connector">↓</div>

        {{-- STEP 5 --}}
        <div class="step-card mb-5">
            <div class="step-number">5</div>
            <div class="step-icon">✅</div>
            <div class="step-title">Konfirmasi Pembayaran oleh Admin</div>
            <div class="step-desc">
                Tim Re-Vouge akan memverifikasi bukti transfer kamu dalam waktu
                <strong>1×24 jam</strong>. Setelah dikonfirmasi, status pesanan berubah ke <strong>"Diproses"</strong>
                dan barang segera disiapkan untuk pengiriman.
            </div>
            <div class="step-detail">
                ⏰ <strong>Jam operasional konfirmasi:</strong><br>
                Senin – Sabtu: 08.00 – 21.00 WIB<br>
                Minggu: 09.00 – 17.00 WIB<br><br>
                💬 Jika dalam 24 jam belum ada konfirmasi, silakan hubungi kami via
                <a href="https://wa.me/{{ config('app.store.whatsapp') }}" target="_blank" style="color:var(--gold); font-weight:600;">WhatsApp</a>
            </div>
        </div>

        <div class="step-connector">↓</div>

        {{-- STEP 6 --}}
        <div class="step-card mb-5">
            <div class="step-number">6</div>
            <div class="step-icon">📦</div>
            <div class="step-title">Paket Dikirim & Lacak Resi</div>
            <div class="step-desc">
                Pesanan kamu dikemas dengan aman dan dikirim via JNT. Nomor resi akan otomatis
                muncul di halaman detail pesananmu. Klik <strong>"Lacak Paket"</strong> untuk memantau
                status pengiriman secara real-time.
            </div>
            <div class="step-detail">
                📍 <strong>Cara cek resi:</strong><br>
                Buka <a href="{{ route('orders.index') }}" style="color:var(--gold); font-weight:600;">Pesanan Saya</a>
                → Klik Detail → Lihat nomor resi → Klik "Lacak Paket"<br><br>
                Atau langsung cek di:
                <a href="https://www.jet.co.id/track/" target="_blank" style="color:var(--gold); font-weight:600;">jet.co.id/track</a>
            </div>
        </div>

        <div class="step-connector">↓</div>

        {{-- STEP 7 --}}
        <div class="step-card" style="border-color: var(--gold);">
            <div class="step-number" style="background:var(--dark); color:var(--gold);">7</div>
            <div class="step-icon">🎉</div>
            <div class="step-title">Paket Diterima — Selamat!</div>
            <div class="step-desc">
                Paket sudah sampai di tanganmu! Periksa kondisi barang sesuai deskripsi.
                Jika ada pertanyaan atau kendala, jangan ragu hubungi kami via WhatsApp.
            </div>
            <div class="step-detail">
                ❤️ <strong>Terima kasih sudah belanja di Re-Vouge!</strong><br>
                Setiap pembelian kamu mendukung fashion berkelanjutan dan
                mengurangi limbah tekstil. Bangga pakai thrifting brand mewah!
            </div>
        </div>
    </div>
</section>

{{-- INFO PENTING --}}
<section style="background:#fff; padding:4rem 0;">
    <div class="container" style="max-width:900px;">
        <div class="text-center mb-5">
            <p class="section-subtitle">Perlu Diketahui</p>
            <h2 class="section-title">Info Penting</h2>
            <div class="divider-gold mx-auto"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div style="text-align:center; padding:1.5rem;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">🔒</div>
                    <div style="font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700; margin-bottom:0.75rem;">100% Authentic</div>
                    <div style="color:var(--warm-gray); font-size:0.88rem; line-height:1.7;">
                        Setiap item kami verifikasi keasliannya sebelum dijual. Kami menjamin semua produk adalah original brand.
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="text-align:center; padding:1.5rem;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">📦</div>
                    <div style="font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700; margin-bottom:0.75rem;">Stok Terbatas</div>
                    <div style="color:var(--warm-gray); font-size:0.88rem; line-height:1.7;">
                        Setiap item thrifting biasanya hanya tersedia 1 pcs. Segera checkout sebelum kehabisan!
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="text-align:center; padding:1.5rem;">
                    <div style="font-size:2.5rem; margin-bottom:1rem;">🔄</div>
                    <div style="font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700; margin-bottom:0.75rem;">No Refund Policy</div>
                    <div style="color:var(--warm-gray); font-size:0.88rem; line-height:1.7;">
                        Karena sifat barang thrifting, kami tidak menerima pengembalian barang kecuali terdapat kesalahan dari pihak kami.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-5">
    <div class="container" style="max-width:750px;">
        <div class="text-center mb-5">
            <p class="section-subtitle">Ada Pertanyaan?</p>
            <h2 class="section-title">FAQ</h2>
            <div class="divider-gold mx-auto"></div>
        </div>

        @php
        $faqs = [
            [
                'q' => 'Apakah barang di Re-Vouge dijamin original?',
                'a' => 'Ya, 100%! Setiap item kami periksa dan verifikasi keasliannya sebelum masuk ke katalog. Kami tidak menjual barang palsu atau KW dalam bentuk apapun.'
            ],
            [
                'q' => 'Berapa lama proses pengiriman setelah pembayaran dikonfirmasi?',
                'a' => 'Barang akan kami proses dan kirim dalam 1×24 jam setelah pembayaran dikonfirmasi (hari kerja). Estimasi tiba tergantung lokasi tujuan, biasanya 2-5 hari kerja untuk pengiriman via JNT.'
            ],
            [
                'q' => 'Bagaimana jika nomor WhatsApp saya tidak bisa dihubungi?',
                'a' => 'Pastikan nomor WhatsApp yang kamu isi saat checkout aktif dan bisa menerima pesan. Jika dalam 24 jam belum ada konfirmasi ongkir dari kami, coba hubungi kami lebih dulu via WhatsApp di nomor toko.'
            ],
            [
                'q' => 'Apakah bisa COD (bayar di tempat)?',
                'a' => 'Untuk saat ini COD hanya tersedia untuk area Bandung. Untuk luar Bandung, pembayaran dilakukan via transfer bank terlebih dahulu sebelum barang dikirim.'
            ],
            [
                'q' => 'Apa yang harus dilakukan jika barang tidak sesuai deskripsi?',
                'a' => 'Jika terdapat perbedaan signifikan antara barang yang diterima dengan deskripsi di web, segera hubungi kami via WhatsApp dalam 1×24 jam setelah paket diterima. Kami akan mencarikan solusi terbaik.'
            ],
            [
                'q' => 'Bisakah saya membeli lebih dari 1 item sekaligus?',
                'a' => 'Bisa! Tambahkan semua item yang diinginkan ke keranjang, lalu checkout sekaligus. Ongkir akan dihitung berdasarkan total berat semua item.'
            ],
            [
                'q' => 'Apakah harga bisa ditawar?',
                'a' => 'Harga yang tertera di web sudah merupakan harga terbaik kami. Namun untuk pembelian multiple item sekaligus, silakan hubungi kami via WhatsApp untuk informasi harga bundling.'
            ],
        ];
        @endphp

        @foreach($faqs as $i => $faq)
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq({{ $i }})">
                <span>{{ $faq['q'] }}</span>
                <i class="bi bi-chevron-down" id="faq-icon-{{ $i }}"
                   style="transition:transform 0.3s; color:var(--gold); flex-shrink:0; margin-left:1rem;"></i>
            </div>
            <div class="faq-answer" id="faq-answer-{{ $i }}">
                {{ $faq['a'] }}
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="info-box">
    <div class="container" style="max-width:650px;">
        <div style="font-size:2.5rem; margin-bottom:1rem;">🛍️</div>
        <h2 style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:900; color:#fff; margin-bottom:1rem;">
            Siap Belanja?
        </h2>
        <p style="color:rgba(255,255,255,0.7); margin-bottom:2rem; font-size:0.95rem; line-height:1.8;">
            Temukan koleksi luxury thrifting terbaik kami. Stok terbatas, jangan sampai kehabisan!
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('products.index') }}" class="btn btn-gold" style="padding:0.85rem 2.5rem; font-size:0.9rem;">
                Lihat Koleksi
            </a>
            <a href="https://wa.me/{{ config('app.store.whatsapp') }}" target="_blank"
               style="display:inline-flex; align-items:center; gap:0.5rem; background:#25d366; color:#fff; padding:0.85rem 2rem; font-weight:700; font-size:0.85rem; letter-spacing:1px; text-transform:uppercase; text-decoration:none; transition:opacity 0.3s;"
               onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                <i class="bi bi-whatsapp"></i> Tanya via WA
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
function toggleFaq(index) {
    const answer = document.getElementById('faq-answer-' + index);
    const icon   = document.getElementById('faq-icon-' + index);
    const isOpen = answer.classList.contains('open');

    // Tutup semua
    document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
    document.querySelectorAll('[id^="faq-icon-"]').forEach(i => i.style.transform = 'rotate(0deg)');

    // Buka yang diklik (kalau belum open)
    if (!isOpen) {
        answer.classList.add('open');
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>
@endpush
@endsection