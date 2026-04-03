<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);

        $needConfirmation   = Order::where('status', 'waiting_shipping_confirmation')->count();
        $needPaymentConfirm = Order::where('status', 'waiting_payment_confirmation')->count();

        return view('admin.orders.index', compact('orders', 'needConfirmation', 'needPaymentConfirm'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status'           => 'required|in:waiting_shipping_confirmation,waiting_payment_confirmation,pending,processing,shipped,delivered,cancelled',
        'payment_status'   => 'required|in:unpaid,paid',
        'shipping_cost'    => 'nullable|numeric|min:0',
        'shipping_service' => 'nullable|string|max:100',
        'tracking_number'  => 'nullable|string|max:100',
    ]);

    $data = $request->only('status', 'payment_status', 'shipping_service');

    // Hitung total dengan ongkir
    if ($request->filled('shipping_cost')) {
        $data['shipping_cost']       = $request->shipping_cost;
        $data['total_with_shipping'] = $order->total_amount + $request->shipping_cost;
    }

    // Nomor resi — hanya auto-set shipped kalau resi BARU diisi
    // (berbeda dari yang sudah tersimpan di DB)
    if ($request->filled('tracking_number')) {
        $newResi = strtoupper(trim($request->tracking_number));
        $data['tracking_number'] = $newResi;

        // Hanya paksa shipped kalau resi baru (belum ada sebelumnya)
        // Kalau resi sudah ada, ikuti status yang dipilih admin
        if (empty($order->tracking_number)) {
            $data['status']         = 'shipped';
            $data['payment_status'] = 'paid';
        }
        // Kalau resi sudah ada sebelumnya → ikuti pilihan admin di dropdown
    }

    $order->update($data);

    $msg = 'Pesanan berhasil diperbarui!';
    if ($request->filled('tracking_number') && empty($order->tracking_number)) {
        $msg = 'Nomor resi disimpan! Status otomatis berubah ke Dikirim.';
    }

    return back()->with('success', $msg);
}

    public function confirmPayment(Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'status'         => 'processing',
        ]);

        return back()->with('success', 'Pembayaran dikonfirmasi! Status pesanan diubah ke Diproses.');
    }
}