@extends('layouts.app')

@section('title', 'Kasir Penjualan Offline')

@section('content')
<div class="form-shell" style="max-width: 900px; margin: 20px auto;">
    <div class="form-shell-header">
        <a href="{{ route('sales.index') }}" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; margin-bottom: 8px; display: inline-block;">&larr; Kembali ke Daftar Penjualan</a>
        <h2>Kasir Penjualan Sepatu (Offline POS)</h2>
        <p>Proses penjualan langsung pelanggan di toko dan kurangi stok fisik secara real-time.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block; margin-bottom: 20px;">
            <strong>Terjadi kesalahan input:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST" id="salesForm">
        @csrf

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="customer_name">Nama Pelanggan (Walk-In / Offline)</label>
                <input type="text" name="customer_name" id="customer_name" class="form-input" value="{{ old('customer_name') }}" placeholder="Contoh: Rian / Pelanggan Toko" required>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="notes">Catatan Kasir (Opsional)</label>
                <input type="text" name="notes" id="notes" class="form-input" value="{{ old('notes') }}" placeholder="Contoh: Pembayaran Tunai / QRIS Toko">
            </div>
        </div>

        <!-- Tabel Item Penjualan -->
        <div style="margin-top: 24px; border-top: 1px solid var(--border); padding-top: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h3 style="font-size: 1.05rem; font-weight: 700;">Item Sepatu yang Dibeli</h3>
                <button type="button" class="btn btn-secondary" onclick="addSaleRow()" style="font-size: 0.825rem; padding: 6px 12px;">
                    + Tambah Baris Sepatu
                </button>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;" id="salesTable">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); font-size: 0.775rem; text-transform: uppercase; color: var(--text-muted); text-align: left;">
                            <th style="padding: 10px 12px; width: 45%;">Koleksi Sepatu (Stok Fisik)</th>
                            <th style="padding: 10px 12px; width: 25%;">Harga Jual Satuan (Rp)</th>
                            <th style="padding: 10px 12px; width: 20%;">Jumlah (Pasang)</th>
                            <th style="padding: 10px 12px; width: 10%; text-align: center;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="salesBody">
                        <tr class="sale-row" style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 10px 12px;">
                                <select name="items[0][product_id]" class="form-select product-select" required onchange="onSaleProductSelect(this)">
                                    <option value="">-- Pilih Sepatu --</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}" data-price="{{ $prod->effective_selling_price }}" data-stock="{{ $prod->stock }}">
                                            {{ $prod->name }} [Stok: {{ $prod->stock }}] - Rp {{ number_format($prod->effective_selling_price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td style="padding: 10px 12px;">
                                <input type="text" class="form-input price-display" readonly value="Rp 0" style="background: #f1f5f9; cursor: not-allowed;">
                            </td>
                            <td style="padding: 10px 12px;">
                                <input type="number" name="items[0][quantity]" class="form-input qty-input" min="1" value="1" required oninput="recalcSaleGrandTotal()">
                            </td>
                            <td style="padding: 10px 12px; text-align: center;">
                                <button type="button" onclick="removeSaleRow(this)" style="background: none; border: none; color: #ef4444; font-size: 1.25rem; cursor: pointer;">&times;</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 16px 20px; margin-top: 20px; display: flex; justify-content: space-between; align-items: baseline;">
                <span style="font-weight: 700; color: var(--text-secondary); font-size: 1rem;">Total Tagihan Kasir:</span>
                <span id="salesGrandTotalDisplay" style="font-size: 1.5rem; font-weight: 800; color: #0f172a; font-family: var(--font-mono);">Rp 0</span>
            </div>
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Proses Transaksi & Potong Stok</button>
        </div>
    </form>
</div>

<script>
    let saleRowIndex = 1;
    const availableProducts = @json($products);

    function addSaleRow() {
        const tbody = document.getElementById('salesBody');
        const tr = document.createElement('tr');
        tr.className = 'sale-row';
        tr.style.borderBottom = '1px solid var(--border)';

        let options = '<option value="">-- Pilih Sepatu --</option>';
        availableProducts.forEach(p => {
            options += `<option value="${p.id}" data-price="${p.selling_price > 0 ? p.selling_price : p.price}" data-stock="${p.stock}">
                ${p.name} [Stok: ${p.stock}] - Rp ${Number(p.selling_price > 0 ? p.selling_price : p.price).toLocaleString('id-ID')}
            </option>`;
        });

        tr.innerHTML = `
            <td style="padding: 10px 12px;">
                <select name="items[${saleRowIndex}][product_id]" class="form-select product-select" required onchange="onSaleProductSelect(this)">
                    ${options}
                </select>
            </td>
            <td style="padding: 10px 12px;">
                <input type="text" class="form-input price-display" readonly value="Rp 0" style="background: #f1f5f9; cursor: not-allowed;">
            </td>
            <td style="padding: 10px 12px;">
                <input type="number" name="items[${saleRowIndex}][quantity]" class="form-input qty-input" min="1" value="1" required oninput="recalcSaleGrandTotal()">
            </td>
            <td style="padding: 10px 12px; text-align: center;">
                <button type="button" onclick="removeSaleRow(this)" style="background: none; border: none; color: #ef4444; font-size: 1.25rem; cursor: pointer;">&times;</button>
            </td>
        `;
        tbody.appendChild(tr);
        saleRowIndex++;
        recalcSaleGrandTotal();
    }

    function removeSaleRow(btn) {
        const rows = document.querySelectorAll('.sale-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
            recalcSaleGrandTotal();
        } else {
            alert('Minimal 1 item sepatu harus dipilih dalam penjualan kasir.');
        }
    }

    function onSaleProductSelect(selectElem) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const price = parseFloat(selectedOpt.getAttribute('data-price')) || 0;
        const stock = parseInt(selectedOpt.getAttribute('data-stock')) || 1;
        const row = selectElem.closest('tr');
        
        row.querySelector('.price-display').value = 'Rp ' + Number(price).toLocaleString('id-ID');
        const qtyInput = row.querySelector('.qty-input');
        qtyInput.max = stock;

        recalcSaleGrandTotal();
    }

    function recalcSaleGrandTotal() {
        let total = 0;
        document.querySelectorAll('.sale-row').forEach(row => {
            const selectElem = row.querySelector('.product-select');
            const selectedOpt = selectElem.options[selectElem.selectedIndex];
            const price = parseFloat(selectedOpt ? selectedOpt.getAttribute('data-price') : 0) || 0;
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            total += (qty * price);
        });
        document.getElementById('salesGrandTotalDisplay').innerText = 'Rp ' + Number(total).toLocaleString('id-ID');
    }
</script>
@endsection
