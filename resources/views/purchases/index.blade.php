@extends('layouts.app')

@section('title', 'Daftar Pembelian & Stock-In')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Transaksi Pembelian (Stock-In)</h1>
            <p style="color: var(--text-muted); font-size: 0.925rem;">Kelola penerimaan pasokan stok sepatu dari mitra distributor/supplier resmi.</p>
        </div>
        <div>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary">+ Input Barang Masuk (Stock-In)</a>
        </div>
    </div>

    <!-- Filter Pencarian -->
    <div class="toolbar-card">
        <form method="GET" action="{{ route('purchases.index') }}" class="search-filter-group" style="width: 100%; flex-wrap: wrap; gap: 8px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor nota (PO-...) atau nama supplier..." class="form-input" style="flex: 2; min-width: 220px;">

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
                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if($purchases->isEmpty())
        <div style="background: var(--bg-card); border: 1px dashed var(--border); border-radius: var(--radius-lg); padding: 48px; text-align: center;">
            <h3 style="font-size: 1.2rem; font-weight: 700;">Belum Ada Transaksi Pembelian</h3>
            <p style="color: var(--text-muted); margin-top: 6px;">Catat pasokan barang masuk dari distributor untuk menambah stok fisik gudang.</p>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary" style="margin-top: 16px;">Buat Nota Pembelian Pertama</a>
        </div>
    @else
        <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card);">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.775rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            <th style="padding: 14px 18px;">No. Nota PO</th>
                            <th style="padding: 14px 18px;">Mitra Supplier</th>
                            <th style="padding: 14px 18px;">Tanggal Terima</th>
                            <th style="padding: 14px 18px;">Item Sepatu Masuk</th>
                            <th style="padding: 14px 18px;">Total Biaya</th>
                            <th style="padding: 14px 18px;">Petugas</th>
                            <th style="padding: 14px 18px;">Status</th>
                            <th style="padding: 14px 18px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchases as $purchase)
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 14px 18px; font-weight: 700; font-family: var(--font-mono); color: #0f172a;">
                                    {{ $purchase->purchase_number }}
                                </td>
                                <td style="padding: 14px 18px; font-weight: 600;">
                                    {{ $purchase->supplier->name ?? '-' }}
                                </td>
                                <td style="padding: 14px 18px; color: var(--text-secondary);">
                                    {{ $purchase->purchased_at ? $purchase->purchased_at->format('d M Y') : $purchase->created_at->format('d M Y') }}
                                </td>
                                <td style="padding: 14px 18px;">
                                    @foreach($purchase->items as $item)
                                        <div>
                                            <strong>+{{ $item->quantity }}</strong> {{ $item->product->name ?? 'Sepatu' }}
                                        </div>
                                    @endforeach
                                </td>
                                <td style="padding: 14px 18px; font-weight: 800; color: #0f172a;">
                                    Rp {{ number_format($purchase->total, 0, ',', '.') }}
                                </td>
                                <td style="padding: 14px 18px; font-size: 0.85rem; color: var(--text-muted);">
                                    {{ $purchase->user->username ?? $purchase->user->name }}
                                </td>
                                <td style="padding: 14px 18px;">
                                    @if($purchase->status === 'completed')
                                        <span class="badge badge-completed">Selesai</span>
                                    @else
                                        <span class="badge badge-cancelled">Dibatalkan</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 18px; text-align: right;">
                                    <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.8rem;">
                                        Buka Nota
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
                {{ $purchases->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
