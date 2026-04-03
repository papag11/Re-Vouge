<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders    = Order::count();
        $totalRevenue   = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalProducts  = Product::count();
        $totalUsers     = User::where('is_admin', false)->count();
        $recentOrders   = Order::with('user')->latest()->take(5)->get();
        $lowStock       = Product::where('stock', '<=', 2)->take(5)->get();

        // Data notifikasi untuk dashboard
        $notifications  = $this->getNotificationData();

        return view('admin.dashboard', compact(
            'totalOrders', 'totalRevenue', 'totalProducts',
            'totalUsers', 'recentOrders', 'lowStock', 'notifications'
        ));
    }

    // Endpoint JSON untuk polling real-time
    public function notifications(): JsonResponse
    {
        $data = $this->getNotificationData();
        return response()->json($data);
    }

    private function getNotificationData(): array
    {
        $newOrders = Order::where('status', 'waiting_shipping_confirmation')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $paymentProofs = Order::where('status', 'waiting_payment_confirmation')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $shippingConfirm = Order::where('status', 'waiting_shipping_confirmation')
            ->count();

        $lowStockProducts = Product::where('stock', '<=', 2)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return [
            'counts' => [
                'new_orders'      => $newOrders->count(),
                'payment_proofs'  => $paymentProofs->count(),
                'shipping_confirm'=> $shippingConfirm,
                'low_stock'       => $lowStockProducts->count(),
                'total'           => $newOrders->count() + $paymentProofs->count() + $lowStockProducts->count(),
            ],
            'new_orders'       => $newOrders->map(fn($o) => [
                'id'           => $o->id,
                'order_number' => $o->order_number,
                'customer'     => $o->user->name,
                'total'        => 'Rp ' . number_format($o->total_amount, 0, ',', '.'),
                'city'         => $o->city . ', ' . $o->province,
                'time'         => $o->created_at->diffForHumans(),
                'url'          => route('admin.orders.show', $o->id),
            ]),
            'payment_proofs'   => $paymentProofs->map(fn($o) => [
                'id'           => $o->id,
                'order_number' => $o->order_number,
                'customer'     => $o->user->name,
                'total'        => 'Rp ' . number_format($o->final_total, 0, ',', '.'),
                'time'         => $o->payment_proof_uploaded_at?->diffForHumans() ?? '-',
                'url'          => route('admin.orders.show', $o->id),
            ]),
            'low_stock'        => $lowStockProducts->map(fn($p) => [
                'id'    => $p->id,
                'name'  => $p->name,
                'brand' => $p->brand,
                'stock' => $p->stock,
                'url'   => route('admin.products.edit', $p->id),
            ]),
        ];
    }
}