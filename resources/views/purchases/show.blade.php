@extends('layouts.app')

@section('title', 'Nota Pembelian ' . $purchase->purchase_number)

@section('content')
<div style="max-width: 820px; margin: 20px auto;">
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Pembelian</a>
        
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn btn-secondary">Cetak Nota PO</button>

            @if(auth()->user()->role === 'admin' && $purchase->status === 'completed')
                <form action="{{ route('purchases.cancel', $purchase) }}" method="POST" onsubmit="return confirm('Peringatan: Membatalkan nota pembelian ini akan memotong kembali stok yang telah ditambahkan. Lanjutkan pembatalan?');">
                    @csrf
                    <button type="submit" class="btn" style="background: #ef4444; color: #fff;">
                        Batalkan Nota & Tarik Stok
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="invoice-card">
        <div class="invoice-header">
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <span class="nav-logo-badge" style="font-size: 1.1rem; padding: 4px 10px;">KV</span>
                    <h2 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0;">KickVault Warehouse</h2>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
                    Surat Penerimaan Barang Masuk (Goods Receipt Note)
                </p>
            </div>

            <div style="text-align: right;">
                <span style="font-size: 0.775rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); display: block;">NO. PURCHASE ORDER</span>
                <span style="font-size: 1.25rem; font-weight: 800; font-family: var(--font-mono); color: #0f172a; display: block;">{{ $purchase->purchase_number }}</span>
                <div style="margin-top: 6px;">
                    @if($purchase->status === 'completed')
                        <span class="badge badge-completed">Status: Selesai (Stok Masuk)</span>
                    @else
                        <span class="badge badge-cancelled">Status: Dibatalkan (Stok Ditarik)</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="invoice-meta-grid">
            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Mitra Distributor / Supplier</strong>
                <div style="font-weight: 700; font-size: 0.95rem;">{{ $purchase->supplier->name }}</div>
                <div style="font-size: 0.825rem; color: var(--text-secondary);">
                    Kontak: {{ $purchase->supplier->phone ?: $purchase->supplier->contact_info ?: '-' }}
                </div>
            </div>

            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Tanggal Diterima</strong>
                <div style="font-weight: 700; font-size: 0.95rem;">
                    {{ $purchase->purchased_at ? $purchase->purchased_at->format('d F Y') : '-' }}
                </div>
                <div style="font-size: 0.825rem; color: var(--text-secondary);">
                    Petugas: {{ $purchase->user->name ?? $purchase->user->username }}
                </div>
            </div>

            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Keterangan / Dokumen</strong>
                <div style="font-size: 0.85rem; color: var(--text-secondary); font-style: italic;">
                    {{ $purchase->notes ?: 'Tidak ada catatan tambahan.' }}
                </div>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 20px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); font-size: 0.775rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.05em;">
                    <th style="padding: 10px 0;">No.</th>
                    <th style="padding: 10px 12px;">Produk Sepatu / SKU</th>
                    <th style="padding: 10px 12px; text-align: right;">Harga Beli Satuan</th>
                    <th style="padding: 10px 12px; text-align: center;">Jumlah Masuk</th>
                    <th style="padding: 10px 0; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchase->items as $index => $item)
                    <tr style="border-bottom: 1px solid var(--border); font-size: 0.9rem;">
                        <td style="padding: 12px 0; color: var(--text-muted);">{{ $index + 1 }}.</td>
                        <td style="padding: 12px;">
                            <div style="font-weight: 700; color: #0f172a;">{{ $item->product->name ?? 'Sepatu' }}</div>
                            <div style="font-size: 0.775rem; color: var(--text-muted);">
                                SKU: {{ $item->product->sku ?? '-' }} • Kategori: {{ $item->product->category->name ?? '-' }}
                            </div>
                        </td>
                        <td style="padding: 12px; text-align: right; font-weight: 600;">
                            Rp {{ number_format($item->unit_cost, 0, ',', '.') }}
                        </td>
                        <td style="padding: 12px; text-align: center; font-weight: 700; color: #059669;">
                            +{{ $item->quantity }} pasang
                        </td>
                        <td style="padding: 12px 0; text-align: right; font-weight: 800; color: #0f172a;">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="invoice-total-box">
            <span style="font-size: 1rem; font-weight: 700; color: var(--text-secondary);">TOTAL BIAYA PENGADAAN:</span>
            <span style="font-size: 1.5rem; font-weight: 800; color: #0f172a; font-family: var(--font-mono);">
                Rp {{ number_format($purchase->total, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>
@endsection
