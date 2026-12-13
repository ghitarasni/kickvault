@extends('layouts.app')

@section('title', 'Nota Kasir ' . $sale->sale_number)

@section('content')
<div style="max-width: 820px; margin: 20px auto;">
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Penjualan</a>
        
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn btn-secondary">Cetak Struk Kasir</button>

            @if(auth()->user()->role === 'admin' && $sale->status === 'completed')
                <form action="{{ route('sales.cancel', $sale) }}" method="POST" onsubmit="return confirm('Peringatan: Membatalkan nota penjualan ini akan mengembalikan (restore) seluruh stok sepatu ke inventaris. Lanjutkan?');">
                    @csrf
                    <button type="submit" class="btn" style="background: #ef4444; color: #fff;">
                        Batalkan Nota & Pulihkan Stok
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
                    <h2 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0;">KickVault Official Store</h2>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
                    Struk Resmi Penjualan Kasir Offline (Point of Sale)
                </p>
            </div>

            <div style="text-align: right;">
                <span style="font-size: 0.775rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); display: block;">NO. STRUK KASIR</span>
                <span style="font-size: 1.25rem; font-weight: 800; font-family: var(--font-mono); color: #0f172a; display: block;">{{ $sale->sale_number }}</span>
                <div style="margin-top: 6px;">
                    @if($sale->status === 'completed')
                        <span class="badge badge-completed">Status: Selesai (Lunas)</span>
                    @else
                        <span class="badge badge-cancelled">Status: Dibatalkan (Stok Dipulihkan)</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="invoice-meta-grid">
            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Nama Pelanggan</strong>
                <div style="font-weight: 700; font-size: 0.95rem;">{{ $sale->customer_name ?: 'Pelanggan Kasir Walk-In' }}</div>
                <div style="font-size: 0.825rem; color: var(--text-secondary);">Jenis: Transaksi Offline Store</div>
            </div>

            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Waktu Transaksi</strong>
                <div style="font-weight: 700; font-size: 0.95rem;">
                    {{ $sale->sold_at ? $sale->sold_at->format('d F Y, H:i:s') : $sale->created_at->format('d F Y, H:i:s') }}
                </div>
                <div style="font-size: 0.825rem; color: var(--text-secondary);">
                    Kasir: {{ $sale->user->name ?? $sale->user->username }}
                </div>
            </div>

            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Catatan Kasir</strong>
                <div style="font-size: 0.85rem; color: var(--text-secondary); font-style: italic;">
                    {{ $sale->notes ?: 'Transaksi kasir offline tunai/debit.' }}
                </div>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 20px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); font-size: 0.775rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.05em;">
                    <th style="padding: 10px 0;">No.</th>
                    <th style="padding: 10px 12px;">Produk Sepatu / SKU</th>
                    <th style="padding: 10px 12px; text-align: right;">Harga Satuan</th>
                    <th style="padding: 10px 12px; text-align: center;">Jumlah</th>
                    <th style="padding: 10px 0; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $index => $item)
                    <tr style="border-bottom: 1px solid var(--border); font-size: 0.9rem;">
                        <td style="padding: 12px 0; color: var(--text-muted);">{{ $index + 1 }}.</td>
                        <td style="padding: 12px;">
                            <div style="font-weight: 700; color: #0f172a;">{{ $item->product->name ?? 'Sepatu' }}</div>
                            <div style="font-size: 0.775rem; color: var(--text-muted);">
                                SKU: {{ $item->product->sku ?? '-' }} • Kategori: {{ $item->product->category->name ?? '-' }}
                            </div>
                        </td>
                        <td style="padding: 12px; text-align: right; font-weight: 600;">
                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                        </td>
                        <td style="padding: 12px; text-align: center; font-weight: 700;">
                            {{ $item->quantity }} pasang
                        </td>
                        <td style="padding: 12px 0; text-align: right; font-weight: 800; color: #0f172a;">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="invoice-total-box">
            <span style="font-size: 1rem; font-weight: 700; color: var(--text-secondary);">TOTAL PEMBAYARAN KASIR:</span>
            <span style="font-size: 1.5rem; font-weight: 800; color: #0f172a; font-family: var(--font-mono);">
                Rp {{ number_format($sale->total, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>
@endsection
