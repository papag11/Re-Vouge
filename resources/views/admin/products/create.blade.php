@extends('layouts.app')
@section('title', 'Tambah Produk — Admin')
@section('content')
<div class="container py-5" style="max-width:800px;">
    <h2 class="section-title mb-2">Tambah Produk</h2>
    <div class="divider-gold mb-4"></div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div style="background:#fff; padding:2rem; border:1px solid #eee;">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label-rv">Nama Produk *</label>
                    <input type="text" name="name" class="form-control form-control-rv"
                        value="{{ old('name') }}" required>
                    @error('name') <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div> @enderror
                </div>
               {{-- Ganti col brand_id di create.blade.php --}}
<div class="col-md-6">
    <label class="form-label-rv">Brand *</label>
    <select name="brand_id" class="form-control form-control-rv" required>
        <option value="">-- Pilih Brand --</option>
        @foreach($brands as $brand)
            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                {{ $brand->name }}
            </option>
        @endforeach
    </select>
    @error('brand_id')
        <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>
    @enderror
    <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.3rem;">
        Brand belum ada?
        <a href="{{ route('admin.brands.index') }}" style="color:var(--gold); font-weight:600;">
            Tambah brand dulu →
        </a>
    </div>
</div>
                <div class="col-md-6">
                    <label class="form-label-rv">Kategori *</label>
                    <select name="category_id" class="form-control form-control-rv" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-rv">Kondisi *</label>
                    <select name="condition" class="form-control form-control-rv" required>
                        <option value="good">Good</option>
                        <option value="very_good">Very Good</option>
                        <option value="excellent">Excellent</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-rv">Ukuran</label>
                    <input type="text" name="size" class="form-control form-control-rv"
                        value="{{ old('size') }}" placeholder="XS, S, M, L...">
                </div>
                <div class="col-md-4">
                    <label class="form-label-rv">Harga Jual (Rp) *</label>
                    <input type="number" name="price" class="form-control form-control-rv"
                        value="{{ old('price') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-rv">Harga Original (Rp)</label>
                    <input type="number" name="original_price" class="form-control form-control-rv"
                        value="{{ old('original_price') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label-rv">Stok *</label>
                    <input type="number" name="stock" class="form-control form-control-rv"
                        value="{{ old('stock', 1) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label-rv">Deskripsi *</label>
                    <textarea name="description" class="form-control form-control-rv"
                        rows="4" required>{{ old('description') }}</textarea>
                </div>

                {{-- UPLOAD MULTIPLE FOTO --}}
                <div class="col-12">
                    <label class="form-label-rv">Foto Produk (bisa pilih lebih dari 1)</label>
                    <div style="border:2px dashed #ddd; padding:1.5rem; text-align:center; background:#fafafa; cursor:pointer; transition:border-color 0.3s;"
                         onclick="document.getElementById('imageInput').click()"
                         id="dropZone">
                        <div style="font-size:2rem; margin-bottom:0.5rem;">📸</div>
                        <div style="font-size:0.85rem; color:var(--warm-gray); margin-bottom:0.25rem;">
                            Klik untuk pilih foto produk
                        </div>
                        <div style="font-size:0.75rem; color:#bbb;">
                            JPG, PNG, WEBP — Maks 3MB per foto
                        </div>
                    </div>
                    <input type="file" name="images[]" id="imageInput"
                        multiple accept="image/*" style="display:none"
                        onchange="previewImages(this)">
                    @error('images.*')
                        <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>
                    @enderror

                    {{-- Preview --}}
                    <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-3"></div>
                </div>

                <div class="col-12 d-flex align-items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1"
                        id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                    <label for="is_featured" style="cursor:pointer; font-size:0.85rem; margin:0;">
                        Tampilkan di Featured
                    </label>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-3">
            <button type="submit" class="btn btn-gold">Simpan Produk</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark-rv">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImages(input) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';

    if (input.files) {
        Array.from(input.files).forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.style.cssText = 'position:relative; width:100px; height:100px;';
                div.innerHTML = `
                    <img src="${e.target.result}"
                         style="width:100px; height:100px; object-fit:cover; border:1px solid #eee;">
                    ${i === 0 ? '<div style="position:absolute; bottom:0; left:0; right:0; background:var(--gold); color:var(--dark); font-size:0.6rem; font-weight:700; text-align:center; padding:2px; letter-spacing:1px;">UTAMA</div>' : ''}
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    // Update dropzone text
    const count = input.files.length;
    document.getElementById('dropZone').innerHTML = `
        <div style="font-size:2rem; margin-bottom:0.5rem;">✅</div>
        <div style="font-size:0.85rem; color:var(--dark); font-weight:600;">${count} foto dipilih</div>
        <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.25rem;">Klik untuk ganti pilihan</div>
    `;
}
</script>
@endpush
@endsection