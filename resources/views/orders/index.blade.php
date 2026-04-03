@extends('layouts.app')
@section('title', 'Pesanan Saya — Re-Vouge')
@section('content')
<div class="container py-5">
    <h2 class="section-title mb-2">Pesanan Saya</h2>
    <div class="divider-gold mb-4"></div>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:4rem; margin-bottom:1rem;">📦</div>
            <h4 style="font-family:'Playfair Display',serif;">Belum ada pesanan</h4>
            <a href="{{ route('products.index') }}" class="btn btn-gold mt-3">Mulai Belanja</a>
        </div>
    @else
    <div class="table-responsive">
        <table class="table" style="background:#fff;">
            <thead style="background:var(--dark); color:#fff;">
                <tr>
                    <th style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600; padding:1rem;">No. Pesanan</th>
                    <th style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600; padding:1rem;">Tanggal</th>
                    <th style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600; padding:1rem;">Total</th>
                    <th style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600; padding:1rem;">Resi</th>
                    <th style="font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase; font-weight:600; padding:1rem;">Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:1rem; font-weight:600;">{{ $order->order_number }}</td>
                    <td style="padding:1rem; font-size:0.85rem; color:var(--warm-gray);">{{ $order->created_at->format('d M Y') }}</td>
                    <td style="padding:1rem; font-weight:700;">
                        @if($order->total_with_shipping)
                            Rp {{ number_format($order->total_with_shipping, 0, ',', '.') }}
                        @else
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            <span style="font-size:0.7rem; color:#8e44ad;">+ongkir</span>
                        @endif
                    </td>
                    <td style="padding:1rem;">
                        @if($order->tracking_number)
                            <div style="font-weight:700; font-size:0.85rem; color:#16a085; letter-spacing:1px;">
                                {{ $order->tracking_number }}
                            </div>
                            <a href="{{ $order->tracking_url }}" target="_blank"
                               style="font-size:0.72rem; color:#16a085; text-decoration:none; font-weight:600;">
                                <i class="bi bi-search me-1"></i>Lacak →
                            </a>
                        @else
                            <span style="font-size:0.75rem; color:var(--warm-gray);">—</span>
                        @endif
                    </td>
                    <td style="padding:1rem;">
                        <span style="background:{{ $order->status_color }}; color:#fff; font-size:0.65rem; letter-spacing:1px; text-transform:uppercase; padding:3px 10px; font-weight:600; white-space:nowrap;">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td style="padding:1rem;">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-dark-rv" style="padding:0.3rem 0.8rem; font-size:0.7rem;">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection