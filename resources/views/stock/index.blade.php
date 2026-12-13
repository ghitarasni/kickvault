@extends('layouts.app')

@section('title', 'Histori Transaksi Stok')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--text-primary);">Histori Transaksi Barang Masuk & Keluar</h1>
        <p style="font-size: 0.875rem; color: var(--text-muted);">Audit log perpindahan stok inventaris dengan pencatatan operator</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('stock.in') }}" class="btn btn-primary btn-sm">+ Transaksi Barang Masuk</a>
        <a href="{{ route('stock.out') }}" class="btn btn-secondary btn-sm">- Transaksi Barang Keluar</a>
    </div>
</div>

<!-- Toolbar Filter -->
<div class="toolbar-card">
    <form action="{{ route('stock.index') }}" method="GET" class="search-filter-group">
        <input type="text" name="q" class="form-input" style="max-width: 280px;" placeholder="Cari produk, SKU, atau operator..." value="{{ request('q') }}">

        <select name="type" class="form-select" style="max-width: 170px;" onchange="this.form.submit()">
            <option value="">Semua Tipe Transaksi</option>
            <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk (IN)</option>
            <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar (OUT)</option>
        </select>

        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if(request('q') || request('type'))
            <a href="{{ route('stock.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>
    <div style="font-size: 0.85rem; color: var(--text-muted);">
        Total: <strong>{{ $movements->total() }}</strong> transaksi dicatat
    </div>
</div>

<!-- Table Transaksi -->
<div class="table-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal & Waktu</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Jumlah (Quantity)</th>
                <th>Operator</th>
                <th>Keterangan / Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $m)
                <tr>
                    <td>#{{ $m->id }}</td>
                    <td style="font-size: 0.825rem; color: var(--text-secondary); white-space: nowrap;">
                        {{ $m->created_at->format('Y-m-d H:i:s') }}
                    </td>
                    <td>
                        <strong>{{ $m->product->name ?? 'Produk Dihapus' }}</strong><br>
                        <code style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--text-muted);">{{ $m->product->sku ?? '-' }}</code>
                    </td>
                    <td>
                        <span class="badge {{ $m->type === 'in' ? 'badge-in' : 'badge-out' }}">
                            {{ $m->type === 'in' ? 'MASUK' : 'KELUAR' }}
                        </span>
                    </td>
                    <td style="font-weight: 700;">
                        {{ $m->type === 'in' ? '+' : '-' }}{{ $m->quantity }} pasang
                    </td>
                    <td>
                        {{ $m->user->username ?? '-' }}
                        <span class="user-badge {{ ($m->user->role ?? '') === 'admin' ? 'role-admin' : 'role-staff' }}" style="font-size: 0.65rem;">
                            {{ $m->user->role ?? '-' }}
                        </span>
                    </td>
                    <td style="font-size: 0.825rem; color: var(--text-secondary);">
                        {{ $m->notes ?: '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Belum ada data pergerakan stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($movements->hasPages())
        <div class="pagination">
            <div>Halaman <strong>{{ $movements->currentPage() }}</strong> dari <strong>{{ $movements->lastPage() }}</strong></div>
            <div class="page-buttons">
                @if($movements->onFirstPage())
                    <span class="page-btn" style="opacity: 0.5;">&laquo; Prev</span>
                @else
                    <a href="{{ $movements->previousPageUrl() }}" class="page-btn">&laquo; Prev</a>
                @endif

                @for($i = 1; $i <= $movements->lastPage(); $i++)
                    <a href="{{ $movements->url($i) }}" class="page-btn {{ $i === $movements->currentPage() ? 'active' : '' }}">{{ $i }}</a>
                @endfor

                @if($movements->hasMorePages())
                    <a href="{{ $movements->nextPageUrl() }}" class="page-btn">Next &raquo;</a>
                @else
                    <span class="page-btn" style="opacity: 0.5;">Next &raquo;</span>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
