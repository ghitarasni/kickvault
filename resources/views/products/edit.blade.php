@extends('layouts.app')

@section('title', 'Edit Master Sepatu ' . $product->name)

@section('content')
<div class="form-shell" style="max-width: 720px; margin: 20px auto;">
    <div class="form-shell-header">
        <a href="{{ route('products.index') }}" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; margin-bottom: 8px; display: inline-block;">&larr; Kembali ke Master Produk</a>
        <h2>Edit Master Koleksi Sepatu</h2>
        <p>Hak Akses Administrator: Perbarui spesifikasi, harga beli, harga jual, dan stok minimum</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block;">
            <strong>Terjadi kesalahan input:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label" for="name">Nama Seri Sepatu *</label>
            <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $product->name) }}" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label" for="sku">Kode SKU *</label>
                <input type="text" id="sku" name="sku" class="form-input" value="{{ old('sku', $product->sku) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Kategori Sepatu *</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label" for="purchase_price">Harga Beli Distributor (Rp) *</label>
                <input type="number" id="purchase_price" name="purchase_price" class="form-input" min="0" step="1000" value="{{ old('purchase_price', (float)$product->purchase_price) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="selling_price">Harga Jual Customer (Rp) *</label>
                <input type="number" id="selling_price" name="selling_price" class="form-input" min="0" step="1000" value="{{ old('selling_price', (float)$product->effective_selling_price) }}" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label" for="stock">Stok Fisik (Pasang) *</label>
                <input type="number" id="stock" name="stock" class="form-input" min="0" value="{{ old('stock', $product->stock) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="minimum_stock">Batas Minimum Stok (Alert) *</label>
                <input type="number" id="minimum_stock" name="minimum_stock" class="form-input" min="0" value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Mitra Supplier / Distributor (Relasi Many-to-Many)</label>
            <div style="display: grid; grid-template-columns: 1fr; gap: 8px; background: #f8fafc; padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                @foreach($suppliers as $s)
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; cursor: pointer;">
                        <input type="checkbox" name="suppliers[]" value="{{ $s->id }}" {{ in_array($s->id, old('suppliers', $selectedSuppliers)) ? 'checked' : '' }}>
                        <span>{{ $s->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="image">Ganti Foto Produk (Opsional)</label>
            <input type="file" id="image" name="image" class="form-input" accept="image/jpeg,image/png,image/webp">
            @if(!empty($product->image_path))
                <div style="margin-top: 10px;">
                    <img src="{{ asset('uploads/' . basename($product->image_path)) }}" alt="Foto" style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                </div>
            @endif
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
