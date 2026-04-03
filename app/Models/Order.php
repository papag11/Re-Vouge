<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_name',
        'order_number',
        'total_amount',
        'shipping_cost',
        'total_with_shipping',
        'shipping_service',
        'tracking_number',
        'status',
        'payment_method',
        'payment_status',
        'payment_proof',
        'payment_proof_uploaded_at',
        'shipping_address',
        'city',
        'province',
        'phone',
        'notes',
    ];

    protected $casts = [
        'payment_proof_uploaded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'waiting_shipping_confirmation' => 'Menunggu Konfirmasi Ongkir',
            'waiting_payment_confirmation'  => 'Bukti Dikirim, Menunggu Konfirmasi',
            'pending'                       => 'Pending',
            'processing'                    => 'Diproses',
            'shipped'                       => 'Dikirim',
            'delivered'                     => 'Selesai',
            'cancelled'                     => 'Dibatalkan',
            default                         => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'waiting_shipping_confirmation' => '#8e44ad',
            'waiting_payment_confirmation'  => '#d35400',
            'pending'                       => '#f39c12',
            'processing'                    => '#3498db',
            'shipped'                       => '#16a085',
            'delivered'                     => '#27ae60',
            'cancelled'                     => '#c0392b',
            default                         => '#999',
        };
    }

    public function getFinalTotalAttribute()
    {
        return $this->total_with_shipping ?? $this->total_amount;
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof
            ? asset('storage/' . $this->payment_proof)
            : null;
    }

    public function canUploadProof(): bool
    {
        return $this->payment_method === 'transfer'
            && $this->payment_status === 'unpaid'
            && !in_array($this->status, ['delivered', 'cancelled']);
    }

    // Link tracking JNT otomatis
    public function getTrackingUrlAttribute(): ?string
    {
        if (!$this->tracking_number) return null;
        return 'https://www.jet.co.id/track/' . $this->tracking_number;
    }
}