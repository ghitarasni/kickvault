@extends('layouts.app')

@section('title', auth()->user()->role === 'customer' ? 'Pesanan Saya' : 'Daftar Pesanan & Penjualan')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            @if(auth()->user()->role === 'customer')
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Riwayat Pesanan Saya</h1>
                <p style="color: var(--text-muted); font-size: 0.925rem;">Daftar seluruh transaksi pembelian sepatu Anda di KickVault.</p>
            @else
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Rekap Seluruh Pesanan & Penjualan</h1>
                <p style="color: var(--text-muted); font-size: 0.925rem;">Daftar seluruh nota penjualan customer dan kasir offline.</p>
            @endif
        </div>
        <div>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary">Buka Katalog Sepatu</a>
        </div>
    </div>

    @if(auth()->user()->role !== 'customer')
        <!-- Filter Pencarian untuk Staff / Admin -->
        <div class="toolbar-card">
            <form method="GET" action="{{ route('orders.index') }}" class="search-filter-group" style="width: 100%;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor nota, nama pembeli, atau email..." class="form-input" style="flex: 2; min-width: 240px;">

                <select name="status" class="form-select" style="flex: 1; min-width: 160px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                </select>

                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request('q') || request('status'))
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
        </div>
    @endif

    @if($orders->isEmpty())
        <div style="background: var(--bg-card); border: 1px dashed var(--border); border-radius: var(--radius-lg); padding: 48px; text-align: center;">
            <h3 style="font-size: 1.2rem; font-weight: 700;">Belum Ada Riwayat Pesanan</h3>
            <p style="color: var(--text-muted); margin-top: 6px;">
                @if(auth()->user()->role === 'customer')
                    Anda belum pernah melakukan pembelian sepatu. Silakan jelajahi katalog kami!
                @else
                    Tidak ditemukan data pesanan yang cocok dengan kriteria pencarian.
                @endif
            </p>
            @if(auth()->user()->role === 'customer')
                <a href="{{ route('catalog.index') }}" class="btn btn-primary" style="margin-top: 16px;">Mulai Belanja</a>
            @endif
        </div>
    @else
        <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card);">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.775rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            <th style="padding: 14px 18px;">No. Nota</th>
                            <th style="padding: 14px 18px;">Tanggal & Waktu</th>
                            @if(auth()->user()->role !== 'customer')
                                <th style="padding: 14px 18px;">Nama Pembeli</th>
                            @endif
                            <th style="padding: 14px 18px;">Item Sepatu</th>
                            <th style="padding: 14px 18px;">Total Tagihan</th>
                            <th style="padding: 14px 18px;">Status</th>
                            <th style="padding: 14px 18px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr style="border-bottom: 1px solid var(--border); transition: background 0.15s ease;">
                                <td style="padding: 14px 18px; font-weight: 700; font-family: var(--font-mono); color: #0f172a;">
                                    {{ $order->sale_number }}
                                </td>
                                <td style="padding: 14px 18px; color: var(--text-secondary);">
                                    {{ $order->sold_at ? $order->sold_at->format('d M Y, H:i') : $order->created_at->format('d M Y, H:i') }}
                                </td>
                                @if(auth()->user()->role !== 'customer')
                                    <td style="padding: 14px 18px; font-weight: 600;">
                                        {{ $order->customer_name ?: ($order->user->name ?? 'Kasir Walk-In') }}
                                        <div style="font-size: 0.775rem; color: var(--text-muted); font-weight: 400;">
                                            {{ $order->user->email ?? '-' }}
                                        </div>
                                    </td>
                                @endif
                                <td style="padding: 14px 18px;">
                                    @foreach($order->items as $item)
                                        <div>
                                            <strong>{{ $item->quantity }}x</strong> {{ $item->product->name ?? 'Sepatu' }}
                                        </div>
                                    @endforeach
                                </td>
                                <td style="padding: 14px 18px; font-weight: 800; color: #0f172a;">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td style="padding: 14px 18px;">
                                    @if($order->status === 'completed')
                                        <span class="badge badge-completed">Selesai</span>
                                    @else
                                        <span class="badge badge-cancelled">Dibatalkan</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 18px; text-align: right;">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.8rem;">
                                        Buka Nota
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
