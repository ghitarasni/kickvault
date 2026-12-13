@extends('layouts.app')

@section('title', 'Transaksi Barang Keluar')

@section('content')
<div class="form-shell">
    <div class="form-shell-header">
        <h2>Transaksi Barang Keluar (Stok Out)</h2>
        <p>Pengeluaran unit sepatu untuk pesanan pelanggan atau pengiriman toko</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block;">
            <strong>Gagal memproses transaksi:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock.out.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="product_id">Pilih Produk Sepatu *</label>
            <select id="product_id" name="product_id" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ $selectedProductId === $p->id ? 'selected' : '' }}>
                        [{{ $p->sku }}] {{ $p->name }} (Sisa: {{ $p->stock }} pasang)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="quantity">Jumlah Keluar (Pasang) *</label>
            <input type="number" id="quantity" name="quantity" class="form-input" min="1" placeholder="Contoh: 2" value="{{ old('quantity') }}" required>
            <div class="form-help">Peringatan: Jumlah tidak boleh melebihi sisa stok fisik di gudang.</div>
        </div>

        <div class="form-group">
            <label class="form-label" for="notes">Catatan Transaksi / No. Resi Penjualan</label>
            <textarea id="notes" name="notes" class="form-textarea" rows="3" placeholder="Contoh: Pengiriman order e-commerce #INV-88901">{{ old('notes') }}</textarea>
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('stock.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Transaksi Keluar</button>
        </div>
    </form>
</div>
@endsection
