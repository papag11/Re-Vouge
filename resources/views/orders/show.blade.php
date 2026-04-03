@extends('layouts.app')
@section('title', 'Detail Pesanan — Re-Vouge')
@section('content')
<div class="container py-5" style="max-width:800px;">
    <h2 class="section-title mb-2">Detail Pesanan</h2>
    <div class="divider-gold mb-4"></div>

    {{-- BANNER STATUS --}}
    @if($order->status === 'waiting_shipping_confirmation')
    <div style="background:linear-gradient(135deg,#6c3483,#8e44ad); padding:1.5rem; margin-bottom:1.5rem; color:#fff; display:flex; align-items:center; gap:1rem;">
        <div style="font-size:2rem;">📦</div>
        <div>
            <div style="font-weight:700; margin-bottom:0.3rem;">Menunggu Konfirmasi Ongkir</div>
            <div style="font-size:0.85rem; opacity:0.9;">Kami sedang mengecek ongkir ke <strong>{{ $order->city }}, {{ $order->province }}</strong>. Kami akan menghubungi kamu via WhatsApp <strong>{{ $order->phone }}</strong> segera.</div>
        </div>
    </div>
    @elseif($order->status === 'waiting_payment_confirmation')
    <div style="background:linear-gradient(135deg,#b7440a,#d35400); padding:1.5rem; margin-bottom:1.5rem; color:#fff; display:flex; align-items:center; gap:1rem;">
        <div style="font-size:2rem;">🕐</div>
        <div>
            <div style="font-weight:700; margin-bottom:0.3rem;">Bukti Transfer Diterima</div>
            <div style="font-size:0.85rem; opacity:0.9;">Bukti transfer kamu sedang kami verifikasi. Mohon tunggu konfirmasi dari kami ya.</div>
        </div>
    </div>
    @elseif($order->payment_status === 'paid')
    <div style="background:linear-gradient(135deg,#1e8449,#27ae60); padding:1.5rem; margin-bottom:1.5rem; color:#fff; display:flex; align-items:center; gap:1rem;">
        <div style="font-size:2rem;">✅</div>
        <div>
            <div style="font-weight:700; margin-bottom:0.3rem;">Pembayaran Dikonfirmasi</div>
            <div style="font-size:0.85rem; opacity:0.9;">Pembayaran kamu sudah kami terima. Pesanan sedang diproses!</div>
        </div>
    </div>
    @endif

    {{-- INFO ONGKIR SUDAH DIKONFIRMASI --}}
    @if($order->shipping_cost && $order->status !== 'waiting_shipping_confirmation')
    <div style="background:#eafaf1; padding:1.25rem; border:1px solid #a9dfbf; border-left:4px solid #27ae60; margin-bottom:1.5rem;">
        <div style="font-weight:700; color:#1e8449; margin-bottom:0.3rem;">✓ Ongkir Sudah Dikonfirmasi</div>
        <div style="font-size:0.85rem; color:#1e8449;">
            Layanan: <strong>{{ $order->shipping_service ?? 'JNT' }}</strong> |
            Ongkir: <strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong> |
            Total: <strong>Rp {{ number_format($order->final_total, 0, ',', '.') }}</strong>
        </div>
    </div>
    @endif


{{-- TRACKING & PROGRESS — selalu tampil --}}
<div style="background:#fff; padding:1.5rem; border:1px solid #eee; margin-bottom:1.5rem;">

    {{-- Nomor resi — hanya tampil kalau sudah ada --}}
    @if($order->tracking_number)
    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem; padding-bottom:1.5rem; border-bottom:1px solid #eee;">
        <div>
            <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:#16a085; font-weight:700; margin-bottom:0.5rem;">
                <i class="bi bi-truck me-1"></i> Paket Sudah Dikirim
            </div>
            <div style="font-size:0.75rem; color:var(--warm-gray); margin-bottom:0.25rem;">
                Ekspedisi: <strong>{{ $order->shipping_service ?? 'JNT' }}</strong>
            </div>
            <div style="font-size:0.75rem; color:var(--warm-gray); margin-bottom:0.5rem;">Nomor Resi:</div>
            <div style="font-size:1.4rem; font-weight:900; letter-spacing:3px; color:#16a085;">
                {{ $order->tracking_number }}
            </div>
        </div>
        <div style="display:flex; flex-direction:column; gap:0.5rem; min-width:160px;">
            <a href="{{ $order->tracking_url }}" target="_blank"
               style="display:block; background:#16a085; color:#fff; text-align:center; padding:0.75rem 1.25rem; text-decoration:none; font-weight:700; font-size:0.82rem; letter-spacing:1px; text-transform:uppercase;">
                <i class="bi bi-search me-1"></i> Lacak Paket
            </a>
            <button onclick="
                navigator.clipboard.writeText('{{ $order->tracking_number }}');
                this.innerHTML='<i class=\'bi bi-check2\' style=\'color:#16a085\'></i> Tersalin!';
                setTimeout(() => this.innerHTML='<i class=\'bi bi-clipboard me-1\'></i> Salin Resi', 2000);
            " style="background:#fff; border:1.5px solid #16a085; color:#16a085; padding:0.6rem 1rem; font-size:0.78rem; font-weight:600; letter-spacing:1px; text-transform:uppercase; cursor:pointer;">
                <i class="bi bi-clipboard me-1"></i> Salin Resi
            </button>
        </div>
    </div>
    @endif

    {{-- PROGRESS BAR — selalu tampil --}}
    <div>
        <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--warm-gray); font-weight:700; margin-bottom:1.25rem;">
            Progress Pesanan
        </div>
        <div style="display:flex; align-items:flex-start; justify-content:space-between; position:relative;">

            {{-- Garis background --}}
            <div style="position:absolute; top:16px; left:5%; right:5%; height:2px; background:#eee; z-index:0;"></div>

            @php
                $statusOrder = [
                    'waiting_shipping_confirmation' => 0,
                    'waiting_payment_confirmation'  => 1,
                    'pending'                       => 1,
                    'processing'                    => 2,
                    'shipped'                       => 3,
                    'delivered'                     => 4,
                    'cancelled'                     => -1,
                ];

                $currentStep = $statusOrder[$order->status] ?? 0;

                $steps = [
                    0 => ['label' => 'Pesanan Masuk',  'icon' => 'bi-bag-check'],
                    1 => ['label' => 'Pembayaran OK',  'icon' => 'bi-credit-card'],
                    2 => ['label' => 'Diproses',       'icon' => 'bi-gear'],
                    3 => ['label' => 'Dikirim',        'icon' => 'bi-truck'],
                    4 => ['label' => 'Selesai',        'icon' => 'bi-house-check'],
                ];

                $progressWidth = match(true) {
                    $currentStep >= 4 => '95%',
                    $currentStep >= 3 => '73%',
                    $currentStep >= 2 => '50%',
                    $currentStep >= 1 => '25%',
                    default           => '3%',
                };
            @endphp

            {{-- Garis progress aktif --}}
            <div style="position:absolute; top:16px; left:5%; height:2px; background:#16a085; z-index:0; width:{{ $progressWidth }}; transition:width 0.5s;"></div>

            @foreach($steps as $stepIndex => $step)
            @php
                $done   = $currentStep > $stepIndex;
                $active = $currentStep === $stepIndex;
            @endphp
            <div style="text-align:center; flex:1; position:relative; z-index:1;">
                <div style="
                    width:34px; height:34px; border-radius:50%; margin:0 auto 0.5rem;
                    background:{{ $done ? '#16a085' : ($active ? '#16a085' : '#fff') }};
                    display:flex; align-items:center; justify-content:center;
                    border:2px solid {{ $done || $active ? '#16a085' : '#ddd' }};
                    box-shadow:{{ $active ? '0 0 0 4px rgba(22,160,133,0.2)' : 'none' }};
                    transition:all 0.3s;
                ">
                    <i class="bi {{ $step['icon'] }}"
                       style="font-size:0.9rem; color:{{ $done || $active ? '#fff' : '#ccc' }};"></i>
                </div>
                <div style="
                    font-size:0.68rem; letter-spacing:0.5px;
                    color:{{ $done || $active ? '#16a085' : '#bbb' }};
                    font-weight:{{ $done || $active ? '700' : '400' }};
                    line-height:1.3;
                ">
                    {{ $step['label'] }}
                    @if($active)
                    <div style="font-size:0.6rem; color:#16a085; margin-top:2px;">● Sekarang</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pesan status cancelled --}}
        @if($order->status === 'cancelled')
        <div style="text-align:center; margin-top:1rem; padding:0.75rem; background:#fff5f5; border:1px solid #f5c6cb; color:#c0392b; font-size:0.85rem; font-weight:600;">
            ✕ Pesanan ini telah dibatalkan
        </div>
        @endif
    </div>
</div>

    {{-- INFO PESANAN --}}
    <div style="background:#fff; padding:2rem; border:1px solid #eee; margin-bottom:1.5rem;">
        <div class="row g-3">
            <div class="col-md-6">
                <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--warm-gray); margin-bottom:0.3rem;">No. Pesanan</div>
                <div style="font-weight:700; font-size:1.1rem;">{{ $order->order_number }}</div>
            </div>
            <div class="col-md-6">
                <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--warm-gray); margin-bottom:0.3rem;">Tanggal</div>
                <div>{{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div class="col-md-6">
                <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--warm-gray); margin-bottom:0.3rem;">Status Pesanan</div>
                <span style="background:{{ $order->status_color }}; color:#fff; font-size:0.75rem; letter-spacing:1px; text-transform:uppercase; padding:4px 12px; font-weight:600;">
                    {{ $order->status_label }}
                </span>
            </div>
            <div class="col-md-6">
                <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--warm-gray); margin-bottom:0.3rem;">Pembayaran</div>
                <div style="font-weight:600; color:{{ $order->payment_status === 'paid' ? '#27ae60' : '#c0392b' }}; font-size:0.85rem;">
                    {{ $order->payment_status === 'paid' ? '✓ Lunas' : '✗ Belum Dibayar' }}
                    ({{ $order->payment_method }})
                </div>
            </div>
            <div class="col-12">
                <div style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:var(--warm-gray); margin-bottom:0.3rem;">Alamat Pengiriman</div>
                <div style="font-weight:700; margin-bottom:0.2rem;">{{ $order->recipient_name }}</div>
                <div>{{ $order->shipping_address }}</div>
                <div style="color:var(--warm-gray); font-size:0.85rem;">{{ $order->city }}, {{ $order->province }}</div>
                <div style="color:var(--warm-gray); font-size:0.85rem; margin-top:0.3rem;">
                    <i class="bi bi-whatsapp me-1" style="color:#25d366"></i>{{ $order->phone }}
                </div>
            </div>
        </div>
    </div>

    {{-- ITEM PESANAN --}}
    <div style="background:#fff; padding:2rem; border:1px solid #eee; margin-bottom:1.5rem;">
        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">Item Pesanan</div>
        @foreach($order->items as $item)
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #eee;">
            <div>
                <div style="font-weight:600;">{{ $item->product->name }}</div>
                <div style="color:var(--warm-gray); font-size:0.85rem;">{{ $item->product->brand }} × {{ $item->quantity }}</div>
            </div>
            <div style="font-weight:700;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
        </div>
        @endforeach

        <div class="d-flex justify-content-between py-2" style="font-size:0.95rem;">
            <span style="color:var(--warm-gray);">Subtotal Barang</span>
            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between py-2" style="font-size:0.95rem; border-bottom:1px solid #eee;">
            <span style="color:var(--warm-gray);">Ongkir {{ $order->shipping_service ? '('.$order->shipping_service.')' : '' }}</span>
            @if($order->shipping_cost)
                <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            @else
                <span style="color:#8e44ad; font-weight:600;">Menunggu konfirmasi</span>
            @endif
        </div>
        <div class="d-flex justify-content-between pt-3">
            <strong>Total yang Dibayar</strong>
            <strong style="font-size:1.2rem;">
                @if($order->total_with_shipping)
                    Rp {{ number_format($order->total_with_shipping, 0, ',', '.') }}
                @else
                    <span style="color:#8e44ad;">Rp {{ number_format($order->total_amount, 0, ',', '.') }} + ongkir</span>
                @endif
            </strong>
        </div>
    </div>

    {{-- UPLOAD BUKTI TRANSFER --}}
    @if($order->canUploadProof())
    <div style="background:#fff; padding:2rem; border:1px solid #eee; margin-bottom:1.5rem;">
        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:0.5rem;">Upload Bukti Transfer</div>

        @if(!$order->total_with_shipping)
        <div style="background:#fff9ee; padding:1rem; border-left:3px solid var(--gold); margin-bottom:1rem; font-size:0.85rem; color:var(--warm-gray);">
            <i class="bi bi-info-circle me-1" style="color:var(--gold)"></i>
            Tunggu konfirmasi ongkir dari kami terlebih dahulu sebelum transfer.
        </div>
        @else
        <div style="background:#eafaf1; padding:1rem; border-left:3px solid #27ae60; margin-bottom:1.5rem; font-size:0.85rem;">
            Transfer sebesar <strong style="font-size:1rem;">Rp {{ number_format($order->total_with_shipping, 0, ',', '.') }}</strong>
            ke <strong>{{ config('app.store.bank_name') }} {{ config('app.store.bank_number') }}</strong>
            a/n <strong>{{ config('app.store.bank_holder') }}</strong>
        </div>

        <form method="POST" action="{{ route('orders.uploadProof', $order) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label-rv">Foto Bukti Transfer *</label>
                <input type="file" name="payment_proof" class="form-control form-control-rv"
                    accept="image/jpg,image/jpeg,image/png" required>
                <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.3rem;">
                    Format: JPG, JPEG, PNG. Maksimal 3MB.
                </div>
                @error('payment_proof')
                    <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-gold w-100" style="padding:0.85rem;">
                <i class="bi bi-cloud-upload me-2"></i>Kirim Bukti Transfer
            </button>
        </form>
        @endif
    </div>
    @endif

    {{-- BUKTI SUDAH DIUPLOAD --}}
    @if($order->payment_proof && $order->payment_status === 'unpaid')
    <div style="background:#fff; padding:2rem; border:1px solid #eee; margin-bottom:1.5rem;">
        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1rem;">Bukti Transfer Terkirim</div>
        <div style="display:flex; align-items:flex-start; gap:1rem;">
            <img src="{{ $order->payment_proof_url }}" alt="Bukti Transfer"
                style="width:120px; height:120px; object-fit:cover; border:1px solid #eee; cursor:pointer;"
                onclick="window.open(this.src)">
            <div>
                <div style="color:#d35400; font-weight:600; margin-bottom:0.3rem;">
                    <i class="bi bi-clock me-1"></i>Menunggu Verifikasi Admin
                </div>
                <div style="font-size:0.82rem; color:var(--warm-gray);">
                    Dikirim: {{ $order->payment_proof_uploaded_at?->format('d M Y, H:i') }}
                </div>
                <div style="font-size:0.82rem; color:var(--warm-gray); margin-top:0.3rem;">
                    Klik foto untuk memperbesar
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- INFO TRANSFER (sebelum upload) --}}
    @if($order->payment_method === 'transfer' && $order->payment_status === 'unpaid' && !$order->payment_proof)
    <div style="background:#fff9ee; padding:1.5rem; border:1px solid #f0d080; border-left:4px solid var(--gold); margin-bottom:1.5rem;">
        <div style="font-weight:700; margin-bottom:0.5rem;">💳 Informasi Transfer</div>
        @if($order->total_with_shipping)
        <p style="font-size:0.9rem; margin:0; line-height:1.8;">
            Bank: <strong>{{ config('app.store.bank_name') }}</strong><br>
            No. Rekening: <strong>{{ config('app.store.bank_number') }}</strong><br>
            A/N: <strong>{{ config('app.store.bank_holder') }}</strong><br>
            Nominal: <strong style="font-size:1rem; color:var(--dark);">Rp {{ number_format($order->total_with_shipping, 0, ',', '.') }}</strong>
        </p>
        @else
        <p style="font-size:0.9rem; margin:0; color:var(--warm-gray);">
            <i class="bi bi-clock me-1"></i>Nominal transfer akan dikonfirmasi setelah ongkir dihitung.
        </p>
        @endif
    </div>
    @endif

    {{-- TOMBOL HUBUNGI TOKO --}}
    <div style="background:#fff; padding:1.5rem; border:1px solid #eee; margin-bottom:1.5rem;">
        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1rem;">Ada Pertanyaan?</div>
        <a href="{{ \App\Helpers\WhatsAppHelper::customerToStore($order) }}" target="_blank"
           style="display:flex; align-items:center; gap:0.75rem; background:#25d366; color:#fff; padding:1rem 1.5rem; text-decoration:none; transition:opacity 0.3s;"
           onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
            <i class="bi bi-whatsapp" style="font-size:1.5rem;"></i>
            <div>
                <div style="font-weight:700; font-size:0.9rem;">Hubungi Re-Vouge via WhatsApp</div>
                <div style="font-size:0.78rem; opacity:0.9;">Tanya soal pesanan {{ $order->order_number }}</div>
            </div>
        </a>
    </div>

    <div class="mt-2">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-dark-rv">← Kembali ke Pesanan</a>
    </div>
</div>
@endsection