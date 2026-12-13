@extends('layouts.app')

@section('title', 'Daftar Penjualan Kasir Offline')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Kasir Penjualan Offline</h1>
            <p style="color: var(--text-muted); font-size: 0.925rem;">Kelola transaksi penjualan langsung (walk-in store) dan pemotongan stok otomatis.</p>
        </div>
        <div>
            <a href="{{ route('sales.create') }}" class="btn btn-primary">+ Buka Kasir Penjualan Baru</a>
        </div>
    </div>

    <div class="toolbar-card">
        <form method="GET" action="{{ route('sales.index') }}" class="search-filter-group" style="width: 100%; flex-wrap: wrap; gap: 8px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor nota kasir atau nama pembeli..." class="form-input" style="flex: 2; min-width: 220px;">

            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 0.8rem; color: var(--text-muted);">Dari:</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-input" style="font-size: 0.85rem; padding: 6px 8px;">
            </div>

            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 0.8rem; color: var(--text-muted);">Sampai:</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-input" style="font-size: 0.85rem; padding: 6px 8px;">
            </div>

            <select name="status" class="form-select" style="flex: 1; min-width: 150px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request('q') || request('status') || request('start_date') || request('end_date'))
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if($sales->isEmpty())
        <div style="background: var(--bg-card); border: 1px dashed var(--border); border-radius: var(--radius-lg); padding: 48px; text-align: center;">
            <h3 style="font-size: 1.2rem; font-weight: 700;">Belum Ada Transaksi Kasir</h3>
            <p style="color: var(--text-muted); margin-top: 6px;">Catat transaksi penjualan kasir offline toko untuk mengurangi stok sepatu secara real-time.</p>
            <a href="{{ route('sales.create') }}" class="btn btn-primary" style="margin-top: 16px;">Input Penjualan Kasir</a>
        </div>
    @else
        <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card);">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.775rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            <th style="padding: 14px 18px;">No. Struk Kasir</th>
                            <th style="padding: 14px 18px;">Nama Pelanggan</th>
                            <th style="padding: 14px 18px;">Waktu Transaksi</th>
                            <th style="padding: 14px 18px;">Rincian Item</th>
                            <th style="padding: 14px 18px;">Total Penjualan</th>
                            <th style="padding: 14px 18px;">Kasir</th>
                            <th style="padding: 14px 18px;">Status</th>
                            <th style="padding: 14px 18px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 14px 18px; font-weight: 700; font-family: var(--font-mono); color: #0f172a;">
                                    {{ $sale->sale_number }}
                                </td>
                                <td style="padding: 14px 18px; font-weight: 600;">
                                    {{ $sale->customer_name ?: 'Pelanggan Kasir' }}
                                </td>
                                <td style="padding: 14px 18px; color: var(--text-secondary);">
                                    {{ $sale->sold_at ? $sale->sold_at->format('d M Y, H:i') : $sale->created_at->format('d M Y, H:i') }}
                                </td>
                                <td style="padding: 14px 18px;">
                                    @foreach($sale->items as $item)
                                        <div>
                                            <strong>{{ $item->quantity }}x</strong> {{ $item->product->name ?? 'Sepatu' }}
                                        </div>
                                    @endforeach
                                </td>
                                <td style="padding: 14px 18px; font-weight: 800; color: #0f172a;">
                                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                                </td>
                                <td style="padding: 14px 18px; font-size: 0.85rem; color: var(--text-muted);">
                                    {{ $sale->user->username ?? $sale->user->name }}
                                </td>
                                <td style="padding: 14px 18px;">
                                    @if($sale->status === 'completed')
                                        <span class="badge badge-completed">Selesai</span>
                                    @else
                                        <span class="badge badge-cancelled">Dibatalkan</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 18px; text-align: right;">
                                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.8rem;">
                                        Buka Struk
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
                {{ $sales->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
