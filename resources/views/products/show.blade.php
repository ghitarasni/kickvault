@extends('layouts.app')

@section('title', 'Detail Produk - ' . $product->name)

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali ke Daftar</a>
            <span style="color: var(--text-muted); font-size: 0.85rem;">/ Detail Master Produk</span>
        </div>
        <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">{{ $product->name }}</h1>
        <p style="font-size: 0.875rem; color: var(--text-muted);">
            Kode SKU: <code style="font-family: var(--font-mono); font-weight: 700; color: #2563eb;">{{ $product->sku }}</code> &bull; Kategori: <strong>{{ $product->category->name ?? 'Tanpa Kategori' }}</strong>
        </p>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('purchases.create') }}" class="btn btn-secondary btn-sm">+ Restock / Stock-In</a>
        <a href="{{ route('sales.create') }}" class="btn btn-secondary btn-sm">+ Jual Kasir</a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm">Edit Produk</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Arsipkan (Soft Delete) produk ini? Rekam jejak transaksi tetap terjaga.');" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Arsipkan</button>
            </form>
        @endif
    </div>
</div>

<!-- Informasi Utama & Spesifikasi -->
<div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px; margin-bottom: 28px;">
    <!-- Kartu Foto & Status Stok -->
    <div class="card" style="text-align: center; padding: 20px;">
        @php
            $img = $product->image_path;
            $imgSrc = (!empty($img) && file_exists(public_path('uploads/' . basename($img)))) 
                      ? asset('uploads/' . basename($img)) 
                      : asset('uploads/default.jpg');
        @endphp
        <img src="{{ $imgSrc }}" alt="{{ $product->name }}" style="width: 100%; height: 220px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border); margin-bottom: 16px;">
        
        <div style="margin-bottom: 12px;">
            <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 4px;">Status Fisik Gudang</div>
            @if($product->stock <= 0)
                <span class="badge badge-zero" style="font-size: 1rem; padding: 6px 14px;">Stok Kosong (0)</span>
            @elseif($product->isLowStock())
                <span class="badge badge-low" style="font-size: 1rem; padding: 6px 14px;">⚠️ Stok Menipis ({{ $product->stock }} psg)</span>
            @else
                <span class="badge badge-in" style="font-size: 1rem; padding: 6px 14px;">Tersedia ({{ $product->stock }} psg)</span>
            @endif
        </div>
        <div style="font-size: 0.8rem; color: var(--text-muted);">
            Batas Minimum: <strong>{{ $product->minimum_stock }} pasang</strong>
        </div>
    </div>

    <!-- Spesifikasi Finansial & Master Info -->
    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
            <div class="stat-card">
                <div class="stat-label">Harga Jual Acuan</div>
                <div class="stat-val" style="color: #047857; font-size: 1.4rem;">
                    Rp {{ number_format($product->effective_selling_price, 0, ',', '.') }}
                </div>
                <div class="stat-sub">Harga resmi ritel/kasir</div>
            </div>

            @if(auth()->user()->role === 'admin')
                <div class="stat-card">
                    <div class="stat-label">Harga Beli Distributor</div>
                    <div class="stat-val" style="color: #2563eb; font-size: 1.4rem;">
                        Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                    </div>
                    <div class="stat-sub">Harga modal pembelian</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Margin Keuntungan</div>
                    @php
                        $margin = $product->effective_selling_price - $product->purchase_price;
                        $pct = $product->purchase_price > 0 ? ($margin / $product->purchase_price) * 100 : 0;
                    @endphp
                    <div class="stat-val" style="color: {{ $margin >= 0 ? '#0f172a' : '#b91c1c' }}; font-size: 1.4rem;">
                        Rp {{ number_format($margin, 0, ',', '.') }}
                    </div>
                    <div class="stat-sub">{{ number_format($pct, 1) }}% dari modal</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Valuasi Stok Produk</div>
                    <div class="stat-val" style="color: #64748b; font-size: 1.4rem;">
                        Rp {{ number_format($product->stock * $product->purchase_price, 0, ',', '.') }}
                    </div>
                    <div class="stat-sub">{{ $product->stock }} unit &times; modal</div>
                </div>
            @endif
        </div>

        <!-- Distributor Terkait -->
        <div class="card" style="padding: 16px 20px;">
            <h3 style="font-size: 0.95rem; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Mitra Distributor / Supplier Terhubung</h3>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @forelse($product->suppliers as $sup)
                    <span class="badge" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 0.85rem; padding: 4px 10px;">
                        🏢 {{ $sup->name }} &bull; {{ $sup->phone }}
                    </span>
                @empty
                    <span style="font-size: 0.85rem; color: var(--text-muted);">Belum ada mitra supplier terhubung spesifik.</span>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Audit Kartu Stok & Transaksi -->
<div class="table-card">
    <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 1.05rem; font-weight: 700; color: #0f172a;">Histori Audit Mutasi Stok (Kartu Stok Produk)</h3>
        <span style="font-size: 0.8rem; color: var(--text-muted);">Mencatat seluruh transaksi masuk & keluar secara kronologis</span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 140px;">Waktu</th>
                <th style="width: 110px;">Jenis</th>
                <th style="width: 110px;">Jumlah</th>
                <th>Keterangan / Referensi Nota</th>
                <th style="width: 150px;">Operator</th>
            </tr>
        </thead>
        <tbody>
            @forelse($product->stockMovements()->latest('id')->take(15)->get() as $mv)
                <tr>
                    <td style="font-size: 0.825rem; color: var(--text-muted); font-family: var(--font-mono);">
                        {{ $mv->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <span class="badge {{ $mv->type === 'in' ? 'badge-in' : 'badge-out' }}">
                            {{ $mv->type === 'in' ? 'MASUK (+)' : 'KELUAR (-)' }}
                        </span>
                    </td>
                    <td style="font-weight: 700; font-family: var(--font-mono); color: {{ $mv->type === 'in' ? '#047857' : '#b91c1c' }};">
                        {{ $mv->type === 'in' ? '+' : '-' }}{{ $mv->quantity }} pasang
                    </td>
                    <td style="font-size: 0.875rem;">
                        {{ $mv->notes ?: '-' }}
                    </td>
                    <td style="font-size: 0.825rem; color: var(--text-muted);">
                        {{ $mv->user->name ?? 'Sistem' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 24px; color: var(--text-muted);">
                        Belum ada mutasi stok tercatat untuk produk ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
