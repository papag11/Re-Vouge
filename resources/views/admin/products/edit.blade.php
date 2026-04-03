@extends('layouts.app')
@section('title', 'Edit Produk — Admin')
@section('content')
<div class="container py-5" style="max-width:800px;">
    <h2 class="section-title mb-2">Edit Produk</h2>
    <div class="divider-gold mb-4"></div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}"
          enctype="multipart/form-data">
        @csrf @method('PUT')
        <div style="background:#fff; padding:2rem; border:1px solid #eee;">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label-rv">Nama Produk *</label>
                    <input type="text" name="name" class="form-control form-control-rv"
                        value="{{ old('name', $product->name) }}" required>
                </div>
                {{-- Ganti col brand di edit.blade.php --}}
<div class="col-md-6">
    <label class="form-label-rv">Brand *</label>
    <select name="brand_id" class="form-control form-control-rv" required>
        <option value="">-- Pilih Brand --</option>
        @foreach($brands as $brand)
            <option value="{{ $brand->id }}"
                {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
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
                            <option value="{{ $cat->id }}"
                                {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-rv">Kondisi *</label>
                    <select name="condition" class="form-control form-control-rv" required>
                        @foreach(['good','very_good','excellent'] as $c)
                            <option value="{{ $c }}" {{ $product->condition == $c ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $c)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-rv">Ukuran</label>
                    <input type="text" name="size" class="form-control form-control-rv"
                        value="{{ old('size', $product->size) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label-rv">Harga Jual (Rp) *</label>
                    <input type="number" name="price" class="form-control form-control-rv"
                        value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-rv">Harga Original (Rp)</label>
                    <input type="number" name="original_price" class="form-control form-control-rv"
                        value="{{ old('original_price', $product->original_price) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label-rv">Stok *</label>
                    <input type="number" name="stock" class="form-control form-control-rv"
                        value="{{ old('stock', $product->stock) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label-rv">Deskripsi *</label>
                    <textarea name="description" class="form-control form-control-rv"
                        rows="4" required>{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- FOTO YANG SUDAH ADA --}}
                @if($product->images->isNotEmpty())
                <div class="col-12">
                    <label class="form-label-rv">Foto Saat Ini</label>
                    <div class="d-flex flex-wrap gap-3 mt-2">
                        @foreach($product->images as $i => $img)
                        <div style="position:relative; width:110px;">
                            <img src="{{ $img->url }}"
                                 style="width:110px; height:110px; object-fit:cover; border:2px solid {{ $i === 0 ? 'var(--gold)' : '#eee' }};">
                            @if($i === 0)
                            <div style="position:absolute; bottom:0; left:0; right:0; background:var(--gold); color:var(--dark); font-size:0.6rem; font-weight:700; text-align:center; padding:2px; letter-spacing:1px;">
                                UTAMA
                            </div>
                            @endif
                            {{-- Checkbox hapus --}}
                            <label style="position:absolute; top:4px; right:4px; cursor:pointer; background:#fff; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; box-shadow:0 1px 4px rgba(0,0,0,0.2);">
                                <input type="checkbox" name="delete_images[]"
                                    value="{{ $img->id }}" style="display:none;"
                                    id="del_{{ $img->id }}"
                                    onchange="toggleDeleteMark(this, '{{ $img->id }}')">
                                <span id="del_icon_{{ $img->id }}"
                                      style="font-size:0.75rem; color:#ccc;">✕</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.5rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Klik tanda <strong>✕</strong> pada foto untuk menghapusnya saat disimpan.
                    </div>
                </div>
                @endif

                {{-- UPLOAD FOTO BARU --}}
                <div class="col-12">
                    <label class="form-label-rv">
                        {{ $product->images->isNotEmpty() ? 'Tambah Foto Baru' : 'Upload Foto Produk' }}
                    </label>
                    <div style="border:2px dashed #ddd; padding:1.5rem; text-align:center; background:#fafafa; cursor:pointer;"
                         onclick="document.getElementById('imageInputEdit').click()"
                         id="dropZoneEdit">
                        <div style="font-size:2rem; margin-bottom:0.5rem;">📸</div>
                        <div style="font-size:0.85rem; color:var(--warm-gray);">
                            Klik untuk tambah foto baru
                        </div>
                        <div style="font-size:0.75rem; color:#bbb;">
                            JPG, PNG, WEBP — Maks 3MB per foto
                        </div>
                    </div>
                    <input type="file" name="images[]" id="imageInputEdit"
                        multiple accept="image/*" style="display:none"
                        onchange="previewImagesEdit(this)">
                    <div id="imagePreviewEdit" class="d-flex flex-wrap gap-2 mt-3"></div>
                </div>

                <div class="col-12 d-flex align-items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1"
                        id="is_featured" {{ $product->is_featured ? 'checked' : '' }}>
                    <label for="is_featured" style="cursor:pointer; font-size:0.85rem; margin:0;">
                        Tampilkan di Featured
                    </label>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-3">
            <button type="submit" class="btn btn-gold">Update Produk</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark-rv">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function toggleDeleteMark(checkbox, id) {
    const icon = document.getElementById('del_icon_' + id);
    const img  = checkbox.closest('div[style*="position:relative"]').querySelector('img');
    if (checkbox.checked) {
        icon.style.color  = '#c0392b';
        icon.style.fontWeight = '700';
        img.style.opacity = '0.35';
        img.style.border  = '2px solid #c0392b';
    } else {
        icon.style.color  = '#ccc';
        icon.style.fontWeight = '400';
        img.style.opacity = '1';
        img.style.border  = '2px solid #eee';
    }
}

function previewImagesEdit(input) {
    const preview = document.getElementById('imagePreviewEdit');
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
                    <div style="position:absolute; top:0; left:0; background:#27ae60; color:#fff; font-size:0.6rem; padding:2px 5px; font-weight:700;">NEW</div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
        document.getElementById('dropZoneEdit').innerHTML = `
            <div style="font-size:2rem; margin-bottom:0.5rem;">✅</div>
            <div style="font-size:0.85rem; color:var(--dark); font-weight:600;">${input.files.length} foto baru dipilih</div>
        `;
    }
}
</script>
@endpush
@endsection