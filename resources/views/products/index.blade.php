@extends('layouts.app')

@section('title', 'Master Produk Sepatu')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Master Produk Sepatu (Inventaris)</h1>
        <p style="font-size: 0.875rem; color: var(--text-muted);">
            {{ auth()->user()->role === 'admin' ? 'Kelola katalog inventaris sepatu branded (Tambah, Ubah, Soft Delete).' : 'Katalog inventaris stok sepatu fisik gudang (Mode Lihat Saja).' }}
        </p>
    </div>
    @if(auth()->user()->role === 'admin')
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Koleksi Sepatu</a>
        </div>
    @endif
</div>

<!-- Toolbar Search & Filter -->
<div style="display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap;">
    <a href="{{ route('products.index') }}" class="btn {{ !request('low_stock') ? 'btn-primary' : 'btn-secondary' }} btn-sm">
        Semua Produk
    </a>
    <a href="{{ route('products.index', ['low_stock' => 1]) }}" class="btn {{ request('low_stock') ? 'btn-danger' : 'btn-secondary' }} btn-sm">
        ⚠️ Peringatan Stok Menipis (&le; Min)
    </a>
</div>

<div class="toolbar-card">
    <form action="{{ route('products.index') }}" method="GET" class="search-filter-group">
        @if(request('low_stock'))
            <input type="hidden" name="low_stock" value="1">
        @endif
        <input 
            type="text" 
            name="q" 
            class="form-input" 
            style="max-width: 260px;" 
            placeholder="Cari seri atau SKU..." 
            value="{{ request('q') }}"
        >
        
        <select name="category" class="form-select" style="max-width: 200px;" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="sort" class="form-select" style="max-width: 170px;" onchange="this.form.submit()">
            <option value="id" {{ $sort === 'id' ? 'selected' : '' }}>Urut: ID Default</option>
            <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Urut: Nama</option>
            <option value="selling_price" {{ $sort === 'selling_price' ? 'selected' : '' }}>Urut: Harga Jual</option>
            <option value="stock" {{ $sort === 'stock' ? 'selected' : '' }}>Urut: Stok</option>
        </select>

        <select name="order" class="form-select" style="max-width: 140px;" onchange="this.form.submit()">
            <option value="desc" {{ strtolower($order) === 'desc' ? 'selected' : '' }}>Z-A / Tertinggi</option>
            <option value="asc" {{ strtolower($order) === 'asc' ? 'selected' : '' }}>A-Z / Terendah</option>
        </select>

        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if(request('q') || request('category') || request('sort'))
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>
    <div style="font-size: 0.85rem; color: var(--text-muted);">
        Total: <strong>{{ $products->total() }}</strong> produk
    </div>
</div>

<!-- Table Data Produk -->
<div class="table-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Kode SKU</th>
                <th>Nama Seri Sepatu</th>
                <th>Kategori</th>
                @if(auth()->user()->role === 'admin')
                    <th>Harga Beli</th>
                @endif
                <th>Harga Jual</th>
                <th>Stok Gudang</th>
                <th>Batas Min.</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                @php
                    $img = $p->image_path;
                    $imgSrc = (!empty($img) && file_exists(public_path('uploads/' . basename($img)))) 
                              ? asset('uploads/' . basename($img)) 
                              : asset('uploads/default.jpg');
                @endphp
                <tr>
                    <td style="width: 56px;">
                        <img src="{{ $imgSrc }}" alt="{{ $p->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                    </td>
                    <td>
                        <code style="font-family: var(--font-mono); font-size: 0.8rem; background: var(--bg-surface); padding: 3px 6px; border-radius: 4px;">{{ $p->sku }}</code>
                    </td>
                    <td>
                        <strong>{{ $p->name }}</strong>
                    </td>
                    <td>
                        <span class="badge" style="background: #f1f5f9; color: var(--text-primary); border: 1px solid var(--border);">
                            {{ $p->category->name ?? 'Umum' }}
                        </span>
                    </td>
                    @if(auth()->user()->role === 'admin')
                        <td style="font-size: 0.85rem; color: var(--text-secondary);">
                            Rp {{ number_format($p->purchase_price, 0, ',', '.') }}
                        </td>
                    @endif
                    <td style="font-weight: 700; color: #047857;">
                        Rp {{ number_format($p->effective_selling_price, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($p->stock <= 0)
                            <span class="badge badge-zero">0 (Habis)</span>
                        @elseif($p->isLowStock())
                            <span class="badge badge-low">{{ $p->stock }} (Menipis)</span>
                        @else
                            <span class="badge badge-in">{{ $p->stock }} pasang</span>
                        @endif
                    </td>
                    <td style="font-size: 0.85rem; color: var(--text-muted);">
                        {{ $p->minimum_stock }} psg
                    </td>
                    <td style="text-align: right;">
                        <div style="display: flex; gap: 6px; justify-content: flex-end;">
                            <a href="{{ route('products.show', $p) }}" class="btn btn-secondary btn-sm">Detail</a>
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.edit', $p) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" onsubmit="return confirm('Arsipkan (Soft Delete) produk {{ addslashes($p->name) }}? Produk akan disembunyikan dari inventaris aktif namun relasi transaksi tetap aman.');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 9 : 8 }}" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Tidak ada produk ditemukan sesuai filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
        {{ $products->links() }}
    </div>
</div>
@endsection
