<?php

namespace App\Helpers;

use App\Models\Order;

class WhatsAppHelper
{
    /**
     * Generate link WA dari admin ke customer
     * Berisi detail pesanan lengkap + info ongkir + rekening
     */
    public static function adminToCustomer(Order $order): string
    {
        $store       = config('app.store');
        $customerNo  = self::formatNumber($order->phone);
        $message     = self::buildAdminToCustomerMessage($order, $store);

        return 'https://wa.me/' . $customerNo . '?text=' . urlencode($message);
    }

    /**
     * Generate link WA dari customer ke toko
     */
    public static function customerToStore(Order $order): string
    {
        $storeNo = self::formatNumber(config('app.store.whatsapp'));
        $message = self::buildCustomerToStoreMessage($order);

        return 'https://wa.me/' . $storeNo . '?text=' . urlencode($message);
    }

    /**
     * Buat pesan admin → customer (template lengkap)
     */
    private static function buildAdminToCustomerMessage(Order $order, array $store): string
    {
        // Detail item
        $items = '';
        foreach ($order->items as $item) {
            $subtotal = number_format($item->price * $item->quantity, 0, ',', '.');
            $price    = number_format($item->price, 0, ',', '.');
            $items   .= "  • {$item->product->name} ({$item->product->brand})\n";
            $items   .= "    {$item->quantity} x Rp {$price} = Rp {$subtotal}\n";
        }

        // Harga
        $totalBarang = number_format($order->total_amount, 0, ',', '.');

        if ($order->shipping_cost) {
            $ongkir      = number_format($order->shipping_cost, 0, ',', '.');
            $totalAkhir  = number_format($order->total_with_shipping, 0, ',', '.');
            $ekspedisi   = $order->shipping_service ?? 'JNT';

            $infoOngkir = "✅ *Ongkos Kirim ({$ekspedisi}):* Rp {$ongkir}\n"
                        . "💰 *TOTAL YANG DIBAYAR: Rp {$totalAkhir}*\n";

            $infoBayar  = "━━━━━━━━━━━━━━━━━\n"
                        . "💳 *Info Pembayaran:*\n"
                        . "Bank : *{$store['bank_name']}*\n"
                        . "No.Rek : *{$store['bank_number']}*\n"
                        . "A/N : *{$store['bank_holder']}*\n"
                        . "Nominal : *Rp {$totalAkhir}*\n\n"
                        . "Setelah transfer, mohon kirim bukti pembayaran ke WhatsApp ini ya kak 🙏";
        } else {
            $infoOngkir = "🚚 *Ongkos Kirim:* Sedang kami cek...\n"
                        . "📦 *Subtotal Barang:* Rp {$totalBarang}\n"
                        . "_(Total akhir akan kami info setelah ongkir dikonfirmasi)_\n";

            $infoBayar  = "Kami akan segera mengkonfirmasi ongkir dan total pembayaran. Mohon ditunggu ya kak 🙏";
        }

        $message = "Halo Kak *{$order->user->name}* 👋\n\n"
                 . "Terima kasih sudah berbelanja di *{$store['name']}* ✨\n\n"
                 . "Berikut detail pesanan kakak:\n"
                 . "━━━━━━━━━━━━━━━━━\n"
                 . "📋 *No. Pesanan:* {$order->order_number}\n"
                 . "📍 *Tujuan:* {$order->city}, {$order->province}\n"
                 . "━━━━━━━━━━━━━━━━━\n"
                 . "🛍️ *Item Pesanan:*\n"
                 . $items
                 . "━━━━━━━━━━━━━━━━━\n"
                 . "🏷️ *Subtotal Barang:* Rp {$totalBarang}\n"
                 . $infoOngkir
                 . "━━━━━━━━━━━━━━━━━\n"
                 . $infoBayar;

        return $message;
    }

    /**
     * Buat pesan customer → toko
     */
    private static function buildCustomerToStoreMessage(Order $order): string
    {
        return "Halo Re-Vouge, saya ingin menanyakan pesanan saya:\n\n"
             . "No. Pesanan: *{$order->order_number}*\n"
             . "Nama: *{$order->user->name}*\n\n"
             . "Mohon infonya, terima kasih 🙏";
    }

    /**
     * Format nomor WA — hapus karakter non-angka, 
     * ganti awalan 0 dengan 62
     */
    private static function formatNumber(string $number): string
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        if (!str_starts_with($number, '62')) {
            $number = '62' . $number;
        }

        return $number;
    }
}