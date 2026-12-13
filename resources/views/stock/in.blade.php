@extends('layouts.app')

@section('title', 'Transaksi Barang Masuk')

@section('content')
<div class="form-shell">
    <div class="form-shell-header">
        <h2>Transaksi Barang Masuk (Stok In)</h2>
        <p>Penerimaan unit sepatu dari pabrik atau supplier distributor resmi</p>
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

    <form action="{{ route('stock.in.post') }}" method="POST">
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
            <label class="form-label" for="quantity">Jumlah Masuk (Pasang) *</label>
            <input type="number" id="quantity" name="quantity" class="form-input" min="1" placeholder="Contoh: 20" value="{{ old('quantity') }}" required>
            <div class="form-help">Jumlah harus berupa bilangan bulat positif (> 0).</div>
        </div>

        <div class="form-group">
            <label class="form-label" for="notes">Catatan Transaksi / No. Dokumen Penerimaan</label>
            <textarea id="notes" name="notes" class="form-textarea" rows="3" placeholder="Contoh: Restock batch Oktober dari PT Mitra Sepatu Indonesia">{{ old('notes') }}</textarea>
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('stock.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Transaksi Masuk</button>
        </div>
    </form>
</div>
@endsection
