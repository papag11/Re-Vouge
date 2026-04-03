@extends('layouts.app')
@section('title', 'Detail Pesanan — Admin')
@section('content')
<div class="container py-5" style="max-width:950px;">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h2 class="section-title mb-1">{{ $order->order_number }}</h2>
            <div class="divider-gold"></div>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark-rv">← Kembali</a>
    </div>

    <div class="row g-4">
        {{-- KIRI --}}
        <div class="col-md-7">

            {{-- INFO CUSTOMER --}}
            <div style="background:#fff; padding:2rem; border:1px solid #eee; margin-bottom:1.5rem;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">Info Customer</div>
                <div style="font-weight:700; font-size:1rem;">{{ $order->user->name }}</div>
                <div style="color:var(--warm-gray); font-size:0.85rem;">{{ $order->user->email }}</div>

                <div style="margin-top:1rem; padding:1rem; background:#f0fff4; border:1px solid #a9dfbf;">
                    <div style="font-size:0.7rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:700; color:#1e8449; margin-bottom:0.75rem;">
                        <i class="bi bi-whatsapp me-1"></i> Kirim Pesan ke Customer
                    </div>
                    @php $waLink = \App\Helpers\WhatsAppHelper::adminToCustomer($order); @endphp
                    <a href="{{ $waLink }}" target="_blank"
                       style="display:block; background:#25d366; color:#fff; text-align:center; padding:0.75rem; font-weight:700; font-size:0.85rem; letter-spacing:1px; text-transform:uppercase; text-decoration:none;">
                        <i class="bi bi-whatsapp me-2"></i>Chat {{ $order->user->name }} — {{ $order->phone }}
                    </a>
                    <div style="font-size:0.75rem; color:#1e8449; margin-top:0.5rem; text-align:center;">
                        @if($order->shipping_cost)
                            ✓ Pesan sudah include ongkir + info rekening
                        @else
                            ⚠ Isi ongkir dulu agar pesan lengkap
                        @endif
                    </div>
                </div>

                <div style="margin-top:1rem;">
                    <div style="font-size:0.7rem; letter-spacing:1.5px; text-transform:uppercase; color:var(--warm-gray); margin-bottom:0.3rem;">Alamat Tujuan</div>
                    <div style="font-weight:700; margin-bottom:0.2rem;">{{ $order->recipient_name }}</div>
                    <div>{{ $order->shipping_address }}</div>
                    <div style="font-weight:600;">{{ $order->city }}, {{ $order->province }}</div>
                </div>
                @if($order->notes)
                <div style="margin-top:0.75rem; padding:0.75rem; background:#f9f9f9; border-left:3px solid #ddd;">
                    <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:var(--warm-gray);">Catatan</div>
                    <div style="font-size:0.9rem; margin-top:0.25rem;">{{ $order->notes }}</div>
                </div>
                @endif
            </div>

            {{-- BUKTI TRANSFER --}}
            @if($order->payment_proof)
            <div style="background:#fff; padding:2rem; border:1px solid {{ $order->payment_status === 'unpaid' ? '#f0d080' : '#a9dfbf' }}; border-left:4px solid {{ $order->payment_status === 'unpaid' ? '#d35400' : '#27ae60' }}; margin-bottom:1.5rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <div>
                        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700;">Bukti Transfer</div>
                        <div style="font-size:0.78rem; color:var(--warm-gray); margin-top:0.2rem;">
                            Dikirim: {{ $order->payment_proof_uploaded_at?->format('d M Y, H:i') }}
                        </div>
                    </div>
                    @if($order->payment_status === 'unpaid')
                    <span style="background:#d35400; color:#fff; font-size:0.7rem; font-weight:700; letter-spacing:1px; padding:4px 12px; text-transform:uppercase;">
                        Butuh Konfirmasi
                    </span>
                    @else
                    <span style="background:#27ae60; color:#fff; font-size:0.7rem; font-weight:700; letter-spacing:1px; padding:4px 12px; text-transform:uppercase;">
                        ✓ Sudah Dikonfirmasi
                    </span>
                    @endif
                </div>

                <div style="display:flex; gap:1.5rem; align-items:flex-start;">
                    <a href="{{ $order->payment_proof_url }}" target="_blank">
                        <img src="{{ $order->payment_proof_url }}" alt="Bukti Transfer"
                            style="width:140px; height:140px; object-fit:cover; border:1px solid #eee;">
                    </a>
                    <div style="flex:1;">
                        <div style="font-size:0.82rem; color:var(--warm-gray); margin-bottom:1rem;">
                            Klik foto untuk melihat ukuran penuh.
                        </div>
                        @if($order->payment_status === 'unpaid')
                        <form method="POST" action="{{ route('admin.orders.confirmPayment', $order) }}">
                            @csrf
                            <button type="submit" class="btn btn-gold w-100"
                                onclick="return confirm('Konfirmasi pembayaran ini sebagai LUNAS?')"
                                style="padding:0.75rem; font-size:0.85rem;">
                                <i class="bi bi-check-circle me-2"></i>Konfirmasi Lunas
                            </button>
                        </form>
                        <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.5rem; text-align:center;">
                            Status akan berubah ke <strong>Diproses</strong> otomatis.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- PREVIEW PESAN WA --}}
            <div style="background:#fff; padding:2rem; border:1px solid #eee; margin-bottom:1.5rem;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1rem;">Preview Pesan WA</div>
                <div style="background:#e5ddd5; padding:1rem; font-family:monospace; font-size:0.78rem; line-height:1.8; white-space:pre-wrap; max-height:280px; overflow-y:auto;">
@php
$items = '';
foreach ($order->items as $item) {
    $items .= "  • {$item->product->name} ({$item->product->brand})\n";
    $items .= "    {$item->quantity} x Rp " . number_format($item->price, 0, ',', '.') . " = Rp " . number_format($item->price * $item->quantity, 0, ',', '.') . "\n";
}
$totalBarang = number_format($order->total_amount, 0, ',', '.');
$store = config('app.store');
if ($order->shipping_cost) {
    $ongkir = number_format($order->shipping_cost, 0, ',', '.');
    $totalAkhir = number_format($order->total_with_shipping, 0, ',', '.');
    $ekspedisi = $order->shipping_service ?? 'JNT';
    $infoOngkir = "✅ Ongkos Kirim ({$ekspedisi}): Rp {$ongkir}\n💰 TOTAL YANG DIBAYAR: Rp {$totalAkhir}";
    $infoBayar = "━━━━━━━━━━━━━━━━━\n💳 Info Pembayaran:\nBank : {$store['bank_name']}\nNo.Rek : {$store['bank_number']}\nA/N : {$store['bank_holder']}\nNominal : Rp {$totalAkhir}\n\nSetelah transfer, mohon kirim bukti ke WhatsApp ini ya kak 🙏";
} else {
    $infoOngkir = "🚚 Ongkos Kirim: Sedang kami cek...";
    $infoBayar = "Kami akan segera konfirmasi ongkir. Ditunggu ya kak 🙏";
}
echo "Halo Kak {$order->user->name} 👋\n\n";
echo "Terima kasih sudah berbelanja di {$store['name']} ✨\n\n";
echo "📋 No. Pesanan: {$order->order_number}\n";
echo "📍 Tujuan: {$order->city}, {$order->province}\n";
echo "━━━━━━━━━━━━━━━━━\n";
echo "🛍️ Item:\n" . $items;
echo "━━━━━━━━━━━━━━━━━\n";
echo "🏷️ Subtotal: Rp {$totalBarang}\n";
echo $infoOngkir . "\n";
echo "━━━━━━━━━━━━━━━━━\n";
echo $infoBayar;
@endphp
                </div>
            </div>

            {{-- ITEMS --}}
            <div style="background:#fff; padding:2rem; border:1px solid #eee;">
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
                <div class="d-flex justify-content-between py-2" style="font-size:0.9rem;">
                    <span style="color:var(--warm-gray);">Subtotal Barang</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between py-2" style="font-size:0.9rem; border-bottom:1px dashed #eee;">
                    <span style="color:var(--warm-gray);">Ongkir {{ $order->shipping_service ? '('.$order->shipping_service.')' : '' }}</span>
                    @if($order->shipping_cost)
                        <span style="color:#27ae60; font-weight:600;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    @else
                        <span style="color:#8e44ad;">Belum diisi</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between pt-3">
                    <strong>Total Tagihan</strong>
                    <strong style="font-size:1.15rem;">
                        @if($order->total_with_shipping)
                            Rp {{ number_format($order->total_with_shipping, 0, ',', '.') }}
                        @else
                            <span style="color:#8e44ad;">Rp {{ number_format($order->total_amount, 0, ',', '.') }} + ongkir</span>
                        @endif
                    </strong>
                </div>
            </div>
        </div>

        {{-- KANAN: Update Status --}}
        <div class="col-md-5">
            <div style="background:#fff; padding:2rem; border:1px solid #eee; position:sticky; top:100px;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">Update Pesanan</div>

                <div style="background:#f9f9f9; padding:1rem; margin-bottom:1.5rem; border-left:4px solid {{ $order->status_color }};">
                    <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:var(--warm-gray);">Status Sekarang</div>
                    <div style="font-weight:700; margin-top:0.3rem;">{{ $order->status_label }}</div>
                    <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.2rem;">
                        Pembayaran:
                        <strong style="color:{{ $order->payment_status === 'paid' ? '#27ae60' : '#c0392b' }}">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Dibayar' }}
                        </strong>
                    </div>
                </div>

<form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
    @csrf @method('PATCH')

    {{-- INPUT ONGKIR --}}
    <div style="background:#fff9ee; padding:1.25rem; border:1px solid #f0d080; margin-bottom:1.25rem;">
        <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:700; margin-bottom:1rem;">
            <i class="bi bi-truck me-1" style="color:var(--gold)"></i> Input Ongkir
        </div>
        <div class="mb-2">
            <label class="form-label-rv">Layanan Ekspedisi</label>
            <input type="text" name="shipping_service" class="form-control form-control-rv"
                value="{{ $order->shipping_service }}" placeholder="JNT Regular, JNT Cargo...">
        </div>
        <div>
            <label class="form-label-rv">Biaya Ongkir (Rp)</label>
            <input type="number" name="shipping_cost" class="form-control form-control-rv"
                value="{{ $order->shipping_cost }}" placeholder="Contoh: 15000">
        </div>
    </div>

    {{-- INPUT NOMOR RESI --}}
    <div style="background:#e8f8f5; padding:1.25rem; border:1px solid #a9dfbf; margin-bottom:1.25rem;">
        <div style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:700; margin-bottom:0.75rem; color:#1e8449;">
            <i class="bi bi-box-seam me-1"></i> Nomor Resi Pengiriman
        </div>

        @if($order->tracking_number)
        {{-- Resi sudah ada --}}
        <div style="background:#fff; padding:1rem; border:1px solid #a9dfbf; margin-bottom:0.75rem;">
            <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:var(--warm-gray); margin-bottom:0.3rem;">Resi Saat Ini</div>
            <div style="font-size:1.1rem; font-weight:700; letter-spacing:2px; color:#16a085;">
                {{ $order->tracking_number }}
            </div>
            <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.3rem;">
                {{ $order->shipping_service ?? 'JNT' }}
            </div>
        </div>
        <a href="{{ $order->tracking_url }}" target="_blank"
           style="display:block; text-align:center; background:#16a085; color:#fff; padding:0.6rem; font-size:0.78rem; font-weight:700; letter-spacing:1px; text-transform:uppercase; text-decoration:none; margin-bottom:0.75rem;">
            <i class="bi bi-search me-1"></i> Cek Status di JNT
        </a>
        <div style="font-size:0.72rem; color:var(--warm-gray); margin-bottom:0.5rem;">Ubah nomor resi:</div>
        @endif

        <input type="text" name="tracking_number"
            class="form-control form-control-rv"
            value="{{ $order->tracking_number }}"
            placeholder="Contoh: JT1234567890"
            style="text-transform:uppercase; letter-spacing:1px; font-weight:600;">
        <div style="font-size:0.72rem; color:#1e8449; margin-top:0.4rem; line-height:1.5;">
            <i class="bi bi-info-circle me-1"></i>
            Jika diisi, status otomatis berubah ke <strong>Dikirim</strong>
            dan pembayaran otomatis <strong>Lunas</strong>.
        </div>
    </div>

    {{-- STATUS --}}
    <div class="mb-3">
        <label class="form-label-rv">Status Pesanan</label>
        <select name="status" class="form-control form-control-rv">
            @foreach([
                'waiting_shipping_confirmation' => 'Menunggu Konfirmasi Ongkir',
                'waiting_payment_confirmation'  => 'Bukti Dikirim, Menunggu Konfirmasi',
                'pending'    => 'Pending',
                'processing' => 'Diproses',
                'shipped'    => 'Dikirim',
                'delivered'  => 'Selesai',
                'cancelled'  => 'Dibatalkan',
            ] as $val => $label)
            <option value="{{ $val }}" {{ $order->status == $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- PAYMENT STATUS --}}
    <div class="mb-4">
        <label class="form-label-rv">Status Pembayaran</label>
        <select name="payment_status" class="form-control form-control-rv">
            <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
            <option value="paid"   {{ $order->payment_status == 'paid'   ? 'selected' : '' }}>Sudah Dibayar (Lunas)</option>
        </select>
    </div>

    <button type="submit" class="btn btn-gold w-100">Simpan Perubahan</button>
</form>
            </div>
        </div>
    </div>
</div>
@endsection