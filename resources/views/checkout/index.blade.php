@extends('layouts.app')
@section('title', 'Checkout — Re-Vouge')
@section('content')
<div class="container py-5">
    <h2 class="section-title mb-2">Checkout</h2>
    <div class="divider-gold mb-4"></div>

    <form method="POST" action="{{ route('order.place') }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div style="background:#fff; padding:2rem; border:1px solid #eee;">
                    <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">
                        Informasi Pengiriman
                    </div>


                    <div class="mb-3">
                        <label class="form-label-rv">Nama Penerima *</label>
                            <input type="text" name="recipient_name" class="form-control form-control-rv"
                                 value="{{ old('recipient_name', auth()->user()->name) }}"
                                     required placeholder="Nama lengkap penerima paket">
                     <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.3rem;">
                             <i class="bi bi-info-circle me-1"></i>
                                Nama yang akan tertulis di label pengiriman
                        </div>
                        @error('recipient_name')
                    <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>
            @enderror
        </div>

                    <div class="mb-3">
                        <label class="form-label-rv">Alamat Lengkap *</label>
                        <textarea name="shipping_address" class="form-control form-control-rv" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan...">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address') <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-rv">Kota / Kabupaten *</label>
                            <input type="text" name="city" class="form-control form-control-rv" value="{{ old('city') }}" required placeholder="Contoh: Cirebon">
                            @error('city') <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-rv">Provinsi *</label>
                            <input type="text" name="province" class="form-control form-control-rv" value="{{ old('province') }}" required placeholder="Contoh: Jawa Barat">
                            @error('province') <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label-rv">Nomor WhatsApp *</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--warm-gray); font-size:0.9rem;">+62</span>
                            <input type="text" name="phone" class="form-control form-control-rv" value="{{ old('phone') }}" required placeholder="812 3456 7890" style="padding-left:3rem;">
                        </div>
                        <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.3rem;">
                            <i class="bi bi-info-circle"></i> Kami akan menghubungi kamu via WhatsApp untuk konfirmasi ongkir
                        </div>
                        @error('phone') <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label-rv">Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control form-control-rv" rows="2" placeholder="Catatan tambahan untuk pesanan...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-rv">Metode Pembayaran</label>
                        <div class="d-flex gap-3">
                            <label style="flex:1; cursor:pointer;">
                                <input type="radio" name="payment_method" value="transfer" checked class="d-none">
                                <div class="text-center pay-method active-pay" style="border:2px solid var(--dark); padding:1rem;">
                                    <i class="bi bi-bank" style="font-size:1.5rem;"></i>
                                    <div style="font-size:0.75rem; letter-spacing:1px; margin-top:0.5rem; font-weight:600;">Transfer Bank</div>
                                    <div style="font-size:0.7rem; color:var(--warm-gray);">BCA / Mandiri</div>
                                </div>
                            </label>
                            <label style="flex:1; cursor:pointer;">
                                <input type="radio" name="payment_method" value="cod" class="d-none">
                                <div class="text-center pay-method" style="border:1.5px solid #ddd; padding:1rem;">
                                    <i class="bi bi-cash" style="font-size:1.5rem;"></i>
                                    <div style="font-size:0.75rem; letter-spacing:1px; margin-top:0.5rem; font-weight:600;">COD</div>
                                    <div style="font-size:0.7rem; color:var(--warm-gray);">Bayar di tempat</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- INFO ONGKIR -->
                <div style="background:#fff9ee; padding:1.25rem; border:1px solid #f0d080; border-left:4px solid var(--gold); margin-top:1rem;">
                    <div style="font-weight:700; margin-bottom:0.4rem; font-size:0.9rem;">
                        <i class="bi bi-truck me-2" style="color:var(--gold)"></i>Informasi Ongkos Kirim
                    </div>
                    <p style="font-size:0.85rem; color:var(--warm-gray); margin:0; line-height:1.7;">
                        Harga yang ditampilkan <strong>belum termasuk ongkir</strong>. Setelah pesanan masuk, kami akan menghubungi kamu via <strong>WhatsApp</strong> untuk konfirmasi ongkir berdasarkan alamat tujuan. Kamu bisa cek estimasi di <a href="https://www.jnt.id" target="_blank" style="color:var(--gold);">website JNT</a>.
                    </p>
                </div>
            </div>

            <!-- RINGKASAN -->
            <div class="col-lg-5">
                <div style="background:#fff; padding:1.5rem; border:1px solid #eee; position:sticky; top:100px;">
                    <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">Ringkasan Pesanan</div>

                    @foreach($cartItems as $item)
                    <div class="d-flex gap-3 mb-3 pb-3" style="border-bottom:1px solid #eee;">
                        <div style="flex:1; font-size:0.85rem;">
                            <div style="font-weight:600;">{{ Str::limit($item->product->name, 30) }}</div>
                            <div style="color:var(--warm-gray); font-size:0.8rem;">{{ $item->product->brand }} × {{ $item->quantity }}</div>
                        </div>
                        <div style="font-weight:600; font-size:0.9rem; white-space:nowrap;">
                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem;">
                        <span style="color:var(--warm-gray);">Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3" style="font-size:0.9rem;">
                        <span style="color:var(--warm-gray);">Ongkir</span>
                        <span style="color:var(--gold); font-weight:600;">Dikonfirmasi via WA</span>
                    </div>
                    <hr style="border-color:#eee;">
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total Barang</strong>
                        <strong style="font-size:1.1rem;">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <button type="submit" class="btn btn-gold w-100" style="padding:1rem; font-size:0.9rem;">
                        <i class="bi bi-bag-check me-2"></i>Buat Pesanan
                    </button>
                    <p style="font-size:0.75rem; color:var(--warm-gray); text-align:center; margin-top:0.75rem;">
                        Dengan memesan, kamu menyetujui syarat & ketentuan Re-Vouge
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
// Highlight payment method yang dipilih
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.pay-method').forEach(el => {
            el.style.border = '1.5px solid #ddd';
        });
        this.closest('label').querySelector('.pay-method').style.border = '2px solid var(--dark)';
    });
});
</script>
@endpush
@endsection