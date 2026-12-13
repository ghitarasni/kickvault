@extends('layouts.app')

@section('title', 'Mitra Supplier')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Mitra Supplier & Distributor</h1>
            <p style="color: var(--text-muted); font-size: 0.925rem;">
                {{ auth()->user()->role === 'admin' ? 'Kelola data distributor resmi pasokan sepatu (Full CRUD).' : 'Daftar mitra supplier resmi terhubung (Mode Lihat Saja).' }}
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <div>
                <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Daftarkan Supplier</a>
            </div>
        @endif
    </div>

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card);">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.775rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 18px; width: 60px;">No.</th>
                    <th style="padding: 14px 18px;">Nama Perusahaan / Distributor</th>
                    <th style="padding: 14px 18px;">No. Telepon</th>
                    <th style="padding: 14px 18px;">Email Resmi</th>
                    <th style="padding: 14px 18px;">Produk Dipasok</th>
                    <th style="padding: 14px 18px;">Total Transaksi PO</th>
                    @if(auth()->user()->role === 'admin')
                        <th style="padding: 14px 18px; text-align: right; width: 160px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $index => $sup)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 14px 18px; color: var(--text-muted);">{{ $index + 1 }}.</td>
                        <td style="padding: 14px 18px; font-weight: 700; color: #0f172a;">
                            {{ $sup->name }}
                        </td>
                        <td style="padding: 14px 18px; color: var(--text-secondary);">
                            {{ $sup->phone ?: '-' }}
                        </td>
                        <td style="padding: 14px 18px; color: var(--text-secondary);">
                            {{ $sup->email ?: '-' }}
                        </td>
                        <td style="padding: 14px 18px;">
                            <span class="badge" style="background: #e2e8f0; color: #334155;">
                                {{ $sup->products_count }} Produk
                            </span>
                        </td>
                        <td style="padding: 14px 18px;">
                            <span class="badge" style="background: #ecfdf5; color: #047857;">
                                {{ $sup->purchases_count }} Nota PO
                            </span>
                        </td>
                        @if(auth()->user()->role === 'admin')
                            <td style="padding: 14px 18px; text-align: right;">
                                <a href="{{ route('suppliers.edit', $sup) }}" class="btn btn-secondary" style="padding: 4px 10px; font-size: 0.8rem;">
                                    Edit
                                </a>
                                <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus supplier ini? Peringatan: Supplier tidak dapat dihapus jika memiliki histori transaksi pembelian.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" style="padding: 32px; text-align: center; color: var(--text-muted);">
                            Belum ada mitra supplier yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
