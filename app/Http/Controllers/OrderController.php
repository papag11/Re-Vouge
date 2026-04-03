<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'recipient_name'   => 'required|string|max:100', 
            'shipping_address' => 'required|string',
            'city'             => 'required|string|max:100',
            'province'         => 'required|string|max:100',
            'phone'            => 'required|string',
            'payment_method'   => 'required|in:transfer,cod',
            'notes'            => 'nullable|string',
        ]);

        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        $order = Order::create([
            'user_id'          => auth()->id(),
            'recipient_name'      => $request->recipient_name,
            'order_number'     => 'RV-' . strtoupper(Str::random(8)),
            'total_amount'     => $total,
            'shipping_cost'    => null,
            'total_with_shipping' => null,
            'status'           => 'waiting_shipping_confirmation',
            'payment_method'   => $request->payment_method,
            'payment_status'   => 'unpaid',
            'shipping_address' => $request->shipping_address,
            'city'             => $request->city,
            'province'         => $request->province,
            'phone'            => $request->phone,
            'notes'            => $request->notes,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
            $item->product->decrement('stock', $item->quantity);
        }

        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Kami akan menghubungi kamu via WhatsApp untuk konfirmasi ongkir.');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless(
            $order->user_id === auth()->id() || auth()->user()->is_admin,
            403
        );
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    // Upload bukti transfer oleh customer
    public function uploadProof(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if (!$order->canUploadProof()) {
            return back()->with('error', 'Tidak dapat mengupload bukti untuk pesanan ini.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:3048',
        ]);

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $order->update([
            'payment_proof'             => $path,
            'payment_proof_uploaded_at' => now(),
            'status'                    => 'waiting_payment_confirmation',
        ]);

        return back()->with('success', 'Bukti transfer berhasil dikirim! Admin akan mengkonfirmasi pembayaran kamu segera.');
    }
}