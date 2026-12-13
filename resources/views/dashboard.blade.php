@extends('layouts.app')

@section('title', 'Dashboard Metrik')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">
            Dasbor {{ $isAdmin ? 'Eksekutif & Finansial' : 'Operasional Gudang' }}
        </h1>
        <p style="font-size: 0.875rem; color: var(--text-muted);">
            {{ $isAdmin ? 'Ringkasan omzet penjualan, valuasi aset inventaris, dan peringatan stok kritis.' : 'Pantau ketersediaan fisik stok sepatu, barang masuk, dan operasional kasir.' }}
        </p>
    </div>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('purchases.create') }}" class="btn btn-secondary btn-sm">+ Input Barang Masuk</a>
        <a href="{{ route('sales.create') }}" class="btn btn-secondary btn-sm">+ Kasir Offline</a>
        @if($isAdmin)
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">+ Tambah Sepatu</a>
        @endif
    </div>
</div>

<!-- Stat Cards Agregat -->
<div class="stat-grid" style="margin-bottom: 28px;">
    @if($isAdmin)
        <div class="stat-card">
            <div class="stat-label">Total Omzet Penjualan</div>
            <div class="stat-val" style="color: #047857;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            <div class="stat-sub">Dari seluruh transaksi completed</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Penjualan Hari Ini</div>
            <div class="stat-val" style="color: #059669;">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
            <div class="stat-sub">Tanggal {{ now()->format('d/m/Y') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Penjualan Bulan Ini</div>
            <div class="stat-val" style="color: #0284c7;">Rp {{ number_format($monthSales, 0, ',', '.') }}</div>
            <div class="stat-sub">Bulan {{ now()->translatedFormat('F Y') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Valuasi Nilai Aset Stok</div>
            <div class="stat-val" style="color: #2563eb;">Rp {{ number_format($totalAset, 0, ',', '.') }}</div>
            <div class="stat-sub">Total modal stok fisik gudang</div>
        </div>
    @endif

    <div class="stat-card">
        <div class="stat-label">Total Unit Fisik Gudang</div>
        <div class="stat-val" style="color: #0f172a;">{{ number_format($totalStock) }} psg</div>
        <div class="stat-sub">{{ number_format($totalProducts) }} seri sepatu terdaftar</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Transaksi Selesai</div>
        <div class="stat-val" style="color: #475569;">{{ number_format($totalTransactionsCount) }} Nota</div>
        <div class="stat-sub">{{ $totalSalesCount }} Penjualan &bull; {{ $totalPurchasesCount }} Pembelian</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Peringatan Stok Menipis</div>
        <div class="stat-val" style="color: {{ $lowStockCount > 0 ? '#d97706' : '#047857' }};">
            {{ $lowStockCount }} Model
        </div>
        <div class="stat-sub">&le; Batas minimum stok masing-masing</div>
    </div>

    @if($isAdmin)
        <div class="stat-card">
            <div class="stat-label">Biaya Pembelian Distributor</div>
            <div class="stat-val" style="color: #475569;">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ $totalSuppliers }} mitra distributor aktif</div>
        </div>
    @endif
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
    <!-- Peringatan Stok Kritis / Menipis -->
    <div class="table-card" style="margin-bottom: 0;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1rem; font-weight: 700; color: #b45309;">Peringatan Stok Menipis (&le; Min)</h3>
            <a href="{{ route('products.index', ['low_stock' => 1]) }}" style="font-size: 0.8rem; color: var(--info); text-decoration: none; font-weight: 600;">Lihat Semua &rarr;</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sepatu</th>
                    <th>Kategori</th>
                    <th>Sisa Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStockProducts as $lp)
                    <tr>
                        <td>
                            <strong>{{ $lp->name }}</strong><br>
                            <span style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--text-muted);">{{ $lp->sku }}</span>
                        </td>
                        <td>{{ $lp->category->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $lp->stock === 0 ? 'badge-zero' : 'badge-low' }}">
                                {{ $lp->stock }} pasang (min: {{ $lp->minimum_stock }})
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('purchases.create') }}" class="btn btn-secondary btn-sm">+ Restock</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 24px;">
                            Seluruh stok produk sepatu dalam kondisi aman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mutasi Stok Fisik Terkini -->
    <div class="table-card" style="margin-bottom: 0;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1rem; font-weight: 700;">Pergerakan Stok Terkini</h3>
            <a href="{{ route('stock.index') }}" style="font-size: 0.8rem; color: var(--info); text-decoration: none; font-weight: 600;">Lihat Kartu Stok</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sepatu</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMovements as $m)
                    <tr>
                        <td>
                            <strong>{{ $m->product->name ?? 'Sepatu' }}</strong><br>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $m->notes }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $m->type === 'in' ? 'badge-in' : 'badge-out' }}">
                                {{ $m->type === 'in' ? 'Masuk (+)' : 'Keluar (-)' }}
                            </span>
                        </td>
                        <td><strong>{{ $m->quantity }}</strong> pasang</td>
                        <td>
                            {{ $m->user->name ?? $m->user->username ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 24px;">
                            Belum ada rekam transaksi stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($isAdmin && $recentSales->isNotEmpty())
    <!-- Penjualan Terkini Khusus Admin -->
    <div class="table-card" style="margin-top: 24px; margin-bottom: 0;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1rem; font-weight: 700;">Transaksi Penjualan Terkini</h3>
            <a href="{{ route('orders.index') }}" style="font-size: 0.8rem; color: var(--info); text-decoration: none; font-weight: 600;">Semua Pesanan</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Pembeli</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentSales as $rs)
                    <tr>
                        <td style="font-weight: 700; font-family: var(--font-mono);">{{ $rs->sale_number }}</td>
                        <td>{{ $rs->customer_name ?: ($rs->user->name ?? 'Kasir') }}</td>
                        <td>{{ $rs->sold_at ? $rs->sold_at->format('d M Y, H:i') : '-' }}</td>
                        <td style="font-weight: 700; color: #047857;">Rp {{ number_format($rs->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $rs->status === 'completed' ? 'badge-completed' : 'badge-cancelled' }}">
                                {{ ucfirst($rs->status) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('orders.show', $rs) }}" class="btn btn-secondary btn-sm">Buka Nota</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
