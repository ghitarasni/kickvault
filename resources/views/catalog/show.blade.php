@extends('layouts.app')

@section('title', $product->name . ' - Detail Sepatu')

@section('content')
<div style="max-width: 860px; margin: 20px auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('catalog.index') }}" class="btn btn-secondary">&larr; Kembali ke Katalog Sepatu</a>
    </div>

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        <div style="background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 360px; padding: 20px;">
            @if($product->image_path && file_exists(public_path('uploads/' . $product->image_path)))
                <img src="{{ asset('uploads/' . $product->image_path) }}" alt="{{ $product->name }}" style="max-width: 100%; max-height: 360px; object-fit: contain;">
            @else
                <div style="text-align: center; color: var(--text-muted); font-weight: 700;">
                    <div style="font-size: 1.1rem; margin-bottom: 4px;">KickVault Footwear</div>
                    <div style="font-size: 0.85rem; font-weight: 400;">{{ $product->category->name ?? 'Footwear' }}</div>
                </div>
            @endif
        </div>

        <div style="padding: 32px; display: flex; flex-direction: column;">
            <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                {{ $product->category->name ?? 'Kategori' }} &bull; SKU: {{ $product->sku }}
            </div>

            <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 12px;">
                {{ $product->name }}
            </h1>

            <div style="font-size: 1.75rem; font-weight: 800; color: #047857; margin-bottom: 16px; font-family: var(--font-mono);">
                Rp {{ number_format($product->effective_selling_price, 0, ',', '.') }}
            </div>

            <div style="margin-bottom: 24px;">
                @if($product->stock <= 0)
                    <span class="badge badge-zero" style="font-size: 0.85rem; padding: 6px 12px;">Stok Habis</span>
                @elseif($product->isLowStock())
                    <span class="badge badge-low" style="font-size: 0.85rem; padding: 6px 12px;">Sisa {{ $product->stock }} pasang</span>
                @else
                    <span class="badge badge-instock" style="font-size: 0.85rem; padding: 6px 12px;">Stok Tersedia: {{ $product->stock }} pasang</span>
                @endif
            </div>

            @if($product->stock > 0)
                @auth
                    <form action="{{ route('catalog.order') }}" method="POST" style="margin-top: auto;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="form-group">
                            <label class="form-label" for="quantity">Jumlah Pembelian (Pasang)</label>
                            <input type="number" name="quantity" id="quantity" class="form-input" min="1" max="{{ $product->stock }}" value="1" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="notes">Catatan Ukuran (Opsional)</label>
                            <input type="text" name="notes" id="notes" class="form-input" placeholder="Contoh: Ukuran 42">
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 0.95rem;">
                            Beli Sekarang
                        </button>
                    </form>
                @else
                    <div style="margin-top: auto;">
                        <a href="{{ route('login') }}" class="btn btn-primary" style="width: 100%; text-align: center; padding: 12px; font-size: 0.95rem; display: block; text-decoration: none;">
                            Masuk untuk Membeli Sepatu
                        </a>
                    </div>
                @endauth
            @else
                <button type="button" class="btn btn-secondary" style="margin-top: auto; width: 100%; padding: 12px; opacity: 0.6; cursor: not-allowed;" disabled>
                    Stok Produk Sedang Habis
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
