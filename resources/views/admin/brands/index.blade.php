@extends('layouts.app')
@section('title', 'Kelola Brand — Admin')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="section-subtitle">Panel Admin</p>
            <h2 class="section-title">Kelola Brand</h2>
            <div class="divider-gold"></div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark-rv">← Dashboard</a>
    </div>

    <div class="row g-4">
        {{-- FORM TAMBAH BRAND --}}
        <div class="col-md-4">
            <div style="background:#fff; padding:1.5rem; border:1px solid #eee; position:sticky; top:100px;">
                <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">
                    + Tambah Brand Baru
                </div>
                <form method="POST" action="{{ route('admin.brands.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-rv">Nama Brand *</label>
                        <input type="text" name="name" class="form-control form-control-rv"
                            value="{{ old('name') }}" placeholder="Contoh: Gucci"
                            required>
                        @error('name')
                            <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label-rv">Logo Brand</label>
                        <div style="border:2px dashed #ddd; padding:1.25rem; text-align:center; cursor:pointer; background:#fafafa;"
                             onclick="document.getElementById('logoInput').click()"
                             id="logoDropZone">
                            <div style="font-size:1.5rem; margin-bottom:0.3rem;">🏷️</div>
                            <div style="font-size:0.78rem; color:var(--warm-gray);">Klik untuk upload logo</div>
                            <div style="font-size:0.7rem; color:#bbb;">PNG, JPG — Maks 2MB</div>
                        </div>
                        <input type="file" name="logo" id="logoInput"
                            accept="image/*" style="display:none"
                            onchange="previewLogo(this)">
                        <div id="logoPreview" class="mt-2"></div>
                        @error('logo')
                            <div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Tambah Brand</button>
                </form>
            </div>
        </div>

        {{-- LIST BRAND --}}
        <div class="col-md-8">
            @if($brands->isEmpty())
            <div style="background:#fff; padding:3rem; text-align:center; border:1px solid #eee;">
                <div style="font-size:3rem; margin-bottom:1rem;">🏷️</div>
                <div style="font-family:'Playfair Display',serif; font-size:1.2rem; margin-bottom:0.5rem;">Belum ada brand</div>
                <div style="color:var(--warm-gray); font-size:0.9rem;">Tambahkan brand pertamamu di form sebelah kiri.</div>
            </div>
            @else
            <div style="background:#fff; border:1px solid #eee; overflow:hidden;">
                <table class="table table-hover mb-0">
                    <thead style="background:var(--dark); color:#fff;">
                        <tr>
                            <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Logo</th>
                            <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Nama Brand</th>
                            <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Produk</th>
                            <th style="padding:1rem; font-size:0.75rem; letter-spacing:1.5px; text-transform:uppercase;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brands as $brand)
                        <tr style="border-bottom:1px solid #eee;">
                            {{-- LOGO --}}
                            <td style="padding:1rem;">
                                @if($brand->logo_url)
                                    <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}"
                                         style="width:50px; height:50px; object-fit:contain; border:1px solid #eee; padding:4px; background:#fff;">
                                @else
                                    <div style="width:50px; height:50px; background:var(--cream); display:flex; align-items:center; justify-content:center; font-size:1.2rem; color:var(--warm-gray);">
                                        🏷️
                                    </div>
                                @endif
                            </td>

                            {{-- NAMA --}}
                            <td style="padding:1rem;">
                                <div style="font-weight:700; font-size:1rem; font-family:'Playfair Display',serif;">
                                    {{ $brand->name }}
                                </div>
                                <div style="font-size:0.75rem; color:var(--warm-gray);">{{ $brand->slug }}</div>
                            </td>

                            {{-- PRODUK COUNT --}}
                            <td style="padding:1rem;">
                                <span style="background:{{ $brand->products_count > 0 ? 'var(--dark)' : '#eee' }}; color:{{ $brand->products_count > 0 ? 'var(--gold)' : 'var(--warm-gray)' }}; padding:3px 12px; font-size:0.75rem; font-weight:700;">
                                    {{ $brand->products_count }} produk
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td style="padding:1rem;">
                                <div class="d-flex gap-2">
                                    {{-- EDIT BUTTON --}}
                                    <button onclick="openEditModal({{ $brand->id }}, '{{ $brand->name }}', '{{ $brand->logo_url }}')"
                                            class="btn" style="background:var(--dark); color:var(--gold); padding:0.3rem 0.8rem; font-size:0.75rem; border-radius:0;">
                                        Edit
                                    </button>
                                    {{-- HAPUS --}}
                                    @if($brand->products_count === 0)
                                    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}"
                                          onsubmit="return confirm('Hapus brand {{ $brand->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn" style="background:#c0392b; color:#fff; padding:0.3rem 0.8rem; font-size:0.75rem; border-radius:0;">
                                            Hapus
                                        </button>
                                    </form>
                                    @else
                                    <button class="btn" disabled
                                            style="background:#eee; color:#bbb; padding:0.3rem 0.8rem; font-size:0.75rem; border-radius:0;"
                                            title="Tidak bisa dihapus, masih ada produk">
                                        Hapus
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL EDIT BRAND --}}
<div id="editModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; padding:2rem; width:100%; max-width:450px; margin:1rem; position:relative;">
        <button onclick="closeEditModal()"
                style="position:absolute; top:1rem; right:1rem; background:none; border:none; font-size:1.5rem; cursor:pointer; color:var(--warm-gray);">×</button>
        <div style="font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; margin-bottom:1.5rem;">
            Edit Brand
        </div>
        <form method="POST" id="editForm" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label-rv">Nama Brand *</label>
                <input type="text" name="name" id="editName"
                    class="form-control form-control-rv" required>
            </div>
            <div class="mb-4">
                <label class="form-label-rv">Logo Brand</label>
                <div id="currentLogoPreview" class="mb-2"></div>
                <input type="file" name="logo" class="form-control form-control-rv"
                    accept="image/*">
                <div style="font-size:0.75rem; color:var(--warm-gray); margin-top:0.3rem;">
                    Kosongkan jika tidak ingin mengganti logo
                </div>
            </div>
            <button type="submit" class="btn btn-gold w-100">Simpan Perubahan</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewLogo(input) {
    const preview = document.getElementById('logoPreview');
    const dropzone = document.getElementById('logoDropZone');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.innerHTML = `
                <img src="${e.target.result}"
                     style="height:60px; object-fit:contain; border:1px solid #eee; padding:4px;">
            `;
            dropzone.innerHTML = `
                <div style="font-size:1.5rem; margin-bottom:0.3rem;">✅</div>
                <div style="font-size:0.78rem; color:var(--dark); font-weight:600;">Logo dipilih</div>
            `;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function openEditModal(id, name, logoUrl) {
    document.getElementById('editName').value = name;
    document.getElementById('editForm').action = `/admin/brands/${id}`;

    const logoPreview = document.getElementById('currentLogoPreview');
    if (logoUrl) {
        logoPreview.innerHTML = `
            <div style="font-size:0.7rem; color:var(--warm-gray); margin-bottom:0.3rem;">Logo saat ini:</div>
            <img src="${logoUrl}" style="height:50px; object-fit:contain; border:1px solid #eee; padding:4px;">
        `;
    } else {
        logoPreview.innerHTML = '<div style="font-size:0.78rem; color:var(--warm-gray);">Belum ada logo</div>';
    }

    const modal = document.getElementById('editModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.body.style.overflow = '';
}

// Tutup modal klik luar
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>
@endpush
@endsection