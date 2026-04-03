@extends('layouts.app')
@section('title', 'Kelola Pesanan — Admin')
@section('content')
<div class="container py-5">
    {{-- Ganti bagian header di index.blade.php --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1">Kelola Pesanan</h2>
        <div class="divider-gold"></div>
    </div>
    <div class="d-flex gap-2 flex-wrap justify-content-end">
        @if($needConfirmation > 0)
        <div style="background:#8e44ad; color:#fff; padding:0.5rem 1rem; font-size:0.78rem; font-weight:700; letter-spacing:1px;">
            <i class="bi bi-truck me-1"></i> {{ $needConfirmation }} butuh konfirmasi ongkir
        </div>
        @endif
        @if($needPaymentConfirm > 0)
        <div style="background:#d35400; color:#fff; padding:0.5rem 1rem; font-size:0.78rem; font-weight:700; letter-spacing:1px;">
            <i class="bi bi-cash me-1"></i> {{ $needPaymentConfirm }} bukti transfer masuk
        </div>
        @endif
    </div>
</div>

    <div style="background:#fff; border:1px solid #eee; overflow:hidden;">
        <table class="table table-hover mb-0">
            <thead style="background:var(--dark); color:#fff;">
                <tr>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">No. Pesanan</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Customer</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Tujuan</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Total</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Ongkir</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Status</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Tanggal</th>
                    <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr style="border-bottom:1px solid #eee; {{ $order->status === 'waiting_shipping_confirmation' ? 'background:#fdf6ff;' : '' }}">
                    <td style="padding:1rem; font-weight:600;">
                        {{ $order->order_number }}
                        @if($order->status === 'waiting_shipping_confirmation')
                            <span style="display:block; font-size:0.65rem; color:#8e44ad; font-weight:700; letter-spacing:1px;">⚠ BUTUH ONGKIR</span>
                        @endif
                    </td>
                    <td style="padding:1rem; font-size:0.85rem;">
                        <div style="font-weight:600;">{{ $order->user->name }}</div>
                        <div style="color:var(--warm-gray); font-size:0.75rem;">{{ $order->phone }}</div>
                    </td>
                    <td style="padding:1rem; font-size:0.82rem; color:var(--warm-gray);">
                        {{ $order->city }},<br>{{ $order->province }}
                    </td>
                    <td style="padding:1rem; font-weight:700; font-size:0.9rem;">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                    <td style="padding:1rem; font-size:0.85rem;">
                        @if($order->shipping_cost)
                            <span style="color:#27ae60; font-weight:600;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        @else
                            <span style="color:#8e44ad; font-size:0.75rem; font-weight:600;">Belum diisi</span>
                        @endif
                    </td>
                    <td style="padding:1rem;">
                        <span style="background:{{ $order->status_color }}; color:#fff; font-size:0.65rem; letter-spacing:1px; text-transform:uppercase; padding:3px 10px; font-weight:600; white-space:nowrap;">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td style="padding:1rem; font-size:0.8rem; color:var(--warm-gray);">
                        {{ $order->created_at->format('d M Y') }}
                    </td>
                    <td style="padding:1rem;">
                        <div class="d-flex flex-column gap-1">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="btn" style="background:var(--dark); color:var(--gold); padding:0.3rem 0.8rem; font-size:0.72rem; border-radius:0; white-space:nowrap;">
                                Detail
                            </a>
                            @php $waLink = \App\Helpers\WhatsAppHelper::adminToCustomer($order); @endphp
                            <a href="{{ $waLink }}" target="_blank"
                               class="btn" style="background:#25d366; color:#fff; padding:0.3rem 0.8rem; font-size:0.72rem; border-radius:0; white-space:nowrap;">
                                <i class="bi bi-whatsapp me-1"></i> WA
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection