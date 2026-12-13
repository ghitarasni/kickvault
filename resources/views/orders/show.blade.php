@extends('layouts.app')

@section('title', 'Nota Pesanan ' . $sale->sale_number)

@section('content')
<div style="max-width: 820px; margin: 20px auto;">
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">&larr; Kembali ke Riwayat Pesanan</a>
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn btn-primary">Cetak Bukti Nota</button>
            <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Belanja Lagi</a>
        </div>
    </div>

    <div class="invoice-card" id="printable-invoice">
        <div class="invoice-header">
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <span class="nav-logo-badge" style="font-size: 1.1rem; padding: 4px 10px;">KV</span>
                    <h2 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0;">KickVault Footwear</h2>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
                    Distribusi Sepatu Branded Original & Inventaris Resmi<br>
                    Website: kickvault.test | Layanan Pelanggan: cs@kickvault.test
                </p>
            </div>

            <div style="text-align: right;">
                <span style="font-size: 0.775rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); display: block;">BUKTI NOTA TRANSAKSI</span>
                <span style="font-size: 1.25rem; font-weight: 800; font-family: var(--font-mono); color: #0f172a; display: block;">{{ $sale->sale_number }}</span>
                <div style="margin-top: 6px;">
                    @if($sale->status === 'completed')
                        <span class="badge badge-completed">Status: Selesai (Lunas)</span>
                    @else
                        <span class="badge badge-cancelled">Status: Dibatalkan</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="invoice-meta-grid">
            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Informasi Pembeli</strong>
                <div style="font-weight: 700; font-size: 0.95rem;">{{ $sale->customer_name ?: ($sale->user->name ?? 'Customer') }}</div>
                <div style="font-size: 0.825rem; color: var(--text-secondary);">Email: {{ $sale->user->email ?? '-' }}</div>
            </div>

            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Tanggal Pemesanan</strong>
                <div style="font-weight: 700; font-size: 0.95rem;">
                    {{ $sale->sold_at ? $sale->sold_at->format('d F Y, H:i:s') : $sale->created_at->format('d F Y, H:i:s') }}
                </div>
                <div style="font-size: 0.825rem; color: var(--text-secondary);">Jenis: Penjualan Online / Kasir</div>
            </div>

            <div>
                <strong style="font-size: 0.775rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">Catatan Tambahan</strong>
                <div style="font-size: 0.85rem; color: var(--text-secondary); font-style: italic;">
                    {{ $sale->notes ?: 'Tidak ada catatan pesanan khusus.' }}
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Item Sepatu -->
        <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 20px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); font-size: 0.775rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.05em;">
                    <th style="padding: 10px 0;">No.</th>
                    <th style="padding: 10px 12px;">Koleksi Sepatu / SKU</th>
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
                            <div style="font-weight: 700; color: #0f172a;">{{ $item->product->name ?? 'Produk Sepatu' }}</div>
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
            <span style="font-size: 1rem; font-weight: 700; color: var(--text-secondary);">TOTAL TAGIHAN:</span>
            <span style="font-size: 1.5rem; font-weight: 800; color: #0f172a; font-family: var(--font-mono);">
                Rp {{ number_format($sale->total, 0, ',', '.') }}
            </span>
        </div>

        <div style="margin-top: 36px; padding-top: 18px; border-top: 1px solid var(--border); text-align: center; font-size: 0.8rem; color: var(--text-muted);">
            Terima kasih atas kepercayaan Anda memilih koleksi sepatu original di <strong>KickVault</strong>.<br>
            Simpan bukti nota elektronik ini sebagai tanda bukti transaksi yang sah.
        </div>
    </div>
</div>
@endsection
