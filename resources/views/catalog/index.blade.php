@extends('layouts.app')

@section('title', 'Katalog Sepatu')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em;">Katalog Koleksi Sepatu</h1>
            <p style="color: var(--text-muted); font-size: 0.925rem;">Temukan sepatu branded original favorit Anda dengan stok aktual terverifikasi.</p>
        </div>
        @auth
            @if(auth()->user()->role === 'customer')
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Lihat Pesanan Saya</a>
            @endif
        @endauth
    </div>

    <!-- Filter & Pencarian -->
    <div class="toolbar-card">
        <form method="GET" action="{{ route('catalog.index') }}" class="search-filter-group" style="width: 100%;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama sepatu atau SKU..." class="form-input" style="flex: 2; min-width: 200px;">
            
            <select name="category" class="form-select" style="flex: 1; min-width: 160px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="sort" class="form-select" style="flex: 1; min-width: 160px;" onchange="this.form.submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Terendah</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tertinggi</option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A-Z</option>
                <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>Stok Terbanyak</option>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request('q') || request('category') || request('sort'))
                <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <!-- Grid Koleksi Sepatu -->
    @if($products->isEmpty())
        <div style="background: var(--bg-card); border: 1px dashed var(--border); border-radius: var(--radius-lg); padding: 48px; text-align: center; margin-top: 24px;">
            <h3 style="font-size: 1.25rem; font-weight: 700;">Sepatu tidak ditemukan</h3>
            <p style="color: var(--text-muted); margin-top: 6px;">Coba gunakan kata kunci lain atau ubah filter kategori pencarian Anda.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-secondary" style="margin-top: 16px;">Lihat Semua Koleksi</a>
        </div>
    @else
        <div class="catalog-grid">
            @foreach($products as $product)
                <div class="shoe-card">
                    <div class="shoe-img-box">
                        @if($product->image_path && file_exists(public_path('uploads/' . $product->image_path)))
                            <img src="{{ asset('uploads/' . $product->image_path) }}" alt="{{ $product->name }}">
                        @else
                            <div class="shoe-img-placeholder">
                                <span style="font-size: 0.95rem; font-weight: 700; color: var(--text-muted);">KickVault</span>
                                <span style="margin-top: 4px; font-size: 0.8rem;">{{ $product->category->name ?? 'Footwear' }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="shoe-body">
                        <div class="shoe-cat">{{ $product->category->name ?? 'Kategori' }} • SKU: {{ $product->sku }}</div>
                        <h3 class="shoe-title" title="{{ $product->name }}">{{ $product->name }}</h3>

                        <div class="shoe-price">
                            Rp {{ number_format($product->effective_selling_price, 0, ',', '.') }}
                        </div>

                        <div class="shoe-footer">
                            <div>
                                @if($product->stock <= 0)
                                    <span class="badge badge-zero">Stok Habis</span>
                                @elseif($product->isLowStock())
                                    <span class="badge badge-low">Sisa {{ $product->stock }} pasang</span>
                                @else
                                    <span class="badge badge-instock">Stok: {{ $product->stock }} pasang</span>
                                @endif
                            </div>

                            @if($product->stock > 0)
                                @auth
                                    <button type="button" 
                                            class="btn btn-primary" 
                                            style="padding: 6px 14px; font-size: 0.85rem;"
                                            onclick="openBuyModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->effective_selling_price }}, {{ $product->stock }})">
                                        Beli Sepatu
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 6px 14px; font-size: 0.85rem;">
                                        Login untuk Beli
                                    </a>
                                @endauth
                            @else
                                <button type="button" class="btn btn-secondary" style="padding: 6px 14px; font-size: 0.85rem; opacity: 0.6; cursor: not-allowed;" disabled>
                                    Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 28px;">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- Modal Dialog Pembelian Sepatu untuk Customer -->
<div id="buyModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: var(--bg-card); border-radius: var(--radius-lg); max-width: 480px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden; animation: popIn 0.2s ease;">
        <div style="background: #0f172a; color: #fff; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.1rem; font-weight: 700;">Konfirmasi Pembelian Sepatu</h3>
            <button type="button" onclick="closeBuyModal()" style="background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form action="{{ route('catalog.order') }}" method="POST" style="padding: 24px;">
            @csrf
            <input type="hidden" name="product_id" id="modal_product_id">

            <div style="margin-bottom: 16px;">
                <label style="font-size: 0.775rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 4px;">Produk Dipilih</label>
                <div id="modal_product_name" style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary);"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                <div>
                    <label style="font-size: 0.775rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 4px;">Harga Satuan</label>
                    <div id="modal_product_price" style="font-size: 1rem; font-weight: 700; color: #0f172a;"></div>
                </div>
                <div>
                    <label style="font-size: 0.775rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 4px;">Sisa Stok Gudang</label>
                    <div id="modal_product_stock" style="font-size: 1rem; font-weight: 700; color: #059669;"></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="modal_quantity">Jumlah Pasang (Quantity)</label>
                <input type="number" name="quantity" id="modal_quantity" class="form-input" min="1" value="1" required oninput="calculateModalTotal()">
                <p class="form-help">Minimal 1 pasang, maksimal sesuai stok fisik yang tersedia.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="modal_notes">Catatan Ukuran / Pengiriman (Opsional)</label>
                <input type="text" name="notes" id="modal_notes" class="form-input" placeholder="Contoh: Ukuran 42, packaging rapi">
            </div>

            <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 14px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: baseline;">
                <span style="font-weight: 600; color: var(--text-secondary); font-size: 0.9rem;">Total Tagihan Nota:</span>
                <span id="modal_total_display" style="font-size: 1.35rem; font-weight: 800; color: #0f172a;">Rp 0</span>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeBuyModal()">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Konfirmasi & Bayar Pesanan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentPrice = 0;
    let maxStock = 1;

    function openBuyModal(id, name, price, stock) {
        currentPrice = price;
        maxStock = stock;
        document.getElementById('modal_product_id').value = id;
        document.getElementById('modal_product_name').innerText = name;
        document.getElementById('modal_product_price').innerText = 'Rp ' + Number(price).toLocaleString('id-ID');
        document.getElementById('modal_product_stock').innerText = stock + ' pasang';
        
        const qtyInput = document.getElementById('modal_quantity');
        qtyInput.value = 1;
        qtyInput.max = stock;

        calculateModalTotal();

        const modal = document.getElementById('buyModal');
        modal.style.display = 'flex';
    }

    function closeBuyModal() {
        document.getElementById('buyModal').style.display = 'none';
    }

    function calculateModalTotal() {
        const qty = parseInt(document.getElementById('modal_quantity').value) || 1;
        const total = qty * currentPrice;
        document.getElementById('modal_total_display').innerText = 'Rp ' + Number(total).toLocaleString('id-ID');
    }

    // Tutup modal jika user klik background
    window.onclick = function(event) {
        const modal = document.getElementById('buyModal');
        if (event.target === modal) {
            closeBuyModal();
        }
    }
</script>
@endsection
