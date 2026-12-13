@extends('layouts.app')

@section('title', 'Input Barang Masuk (Stock-In)')

@section('content')
<div class="form-shell" style="max-width: 900px; margin: 20px auto;">
    <div class="form-shell-header">
        <a href="{{ route('purchases.index') }}" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; margin-bottom: 8px; display: inline-block;">&larr; Kembali ke Daftar Pembelian</a>
        <h2>Input Barang Masuk (Stock-In / Purchase)</h2>
        <p>Catat pasokan sepatu dari mitra distributor resmi untuk menambah stok fisik gudang.</p>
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

    <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
        @csrf

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="supplier_id">Mitra Distributor / Supplier *</label>
                <select name="supplier_id" id="supplier_id" class="form-select" required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="purchased_at">Tanggal Penerimaan Barang *</label>
                <input type="date" name="purchased_at" id="purchased_at" class="form-input" value="{{ old('purchased_at', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="notes">Catatan Transaksi / Nomor Surat Jalan (Opsional)</label>
            <input type="text" name="notes" id="notes" class="form-input" value="{{ old('notes') }}" placeholder="Contoh: Surat Jalan DO-2026/10/889 dari gudang pusat">
        </div>

        <!-- Tabel Item Sepatu -->
        <div style="margin-top: 24px; border-top: 1px solid var(--border); padding-top: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h3 style="font-size: 1.05rem; font-weight: 700;">Daftar Item Sepatu Masuk</h3>
                <button type="button" class="btn btn-secondary" onclick="addItemRow()" style="font-size: 0.825rem; padding: 6px 12px;">
                    + Tambah Baris Sepatu
                </button>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;" id="itemsTable">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); font-size: 0.775rem; text-transform: uppercase; color: var(--text-muted); text-align: left;">
                            <th style="padding: 10px 12px; width: 45%;">Sepatu (SKU & Nama)</th>
                            <th style="padding: 10px 12px; width: 20%;">Jumlah (Pasang)</th>
                            <th style="padding: 10px 12px; width: 25%;">Harga Beli Satuan (Rp)</th>
                            <th style="padding: 10px 12px; width: 10%; text-align: center;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <tr class="item-row" style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 10px 12px;">
                                <select name="items[0][product_id]" class="form-select product-select" required onchange="onProductSelect(this, 0)">
                                    <option value="">-- Pilih Sepatu --</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}" data-purchase-price="{{ $prod->purchase_price }}">
                                            {{ $prod->name }} (SKU: {{ $prod->sku }}) [Stok Kini: {{ $prod->stock }}]
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td style="padding: 10px 12px;">
                                <input type="number" name="items[0][quantity]" class="form-input qty-input" min="1" value="1" required oninput="recalcGrandTotal()">
                            </td>
                            <td style="padding: 10px 12px;">
                                <input type="number" name="items[0][unit_cost]" class="form-input cost-input" min="0" step="1000" placeholder="Rp 0" required oninput="recalcGrandTotal()">
                            </td>
                            <td style="padding: 10px 12px; text-align: center;">
                                <button type="button" onclick="removeItemRow(this)" style="background: none; border: none; color: #ef4444; font-size: 1.25rem; cursor: pointer;">&times;</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Total Preview -->
            <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 16px 20px; margin-top: 20px; display: flex; justify-content: space-between; align-items: baseline;">
                <span style="font-weight: 700; color: var(--text-secondary); font-size: 1rem;">Total Biaya Pembelian:</span>
                <span id="grandTotalDisplay" style="font-size: 1.5rem; font-weight: 800; color: #0f172a; font-family: var(--font-mono);">Rp 0</span>
            </div>
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Transaksi & Tambah Stok</button>
        </div>
    </form>
</div>

<script>
    let rowIndex = 1;
    const productsData = @json($products);

    function addItemRow() {
        const tbody = document.getElementById('itemsBody');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.style.borderBottom = '1px solid var(--border)';

        let options = '<option value="">-- Pilih Sepatu --</option>';
        productsData.forEach(p => {
            options += `<option value="${p.id}" data-purchase-price="${p.purchase_price}">${p.name} (SKU: ${p.sku}) [Stok Kini: ${p.stock}]</option>`;
        });

        tr.innerHTML = `
            <td style="padding: 10px 12px;">
                <select name="items[${rowIndex}][product_id]" class="form-select product-select" required onchange="onProductSelect(this, ${rowIndex})">
                    ${options}
                </select>
            </td>
            <td style="padding: 10px 12px;">
                <input type="number" name="items[${rowIndex}][quantity]" class="form-input qty-input" min="1" value="1" required oninput="recalcGrandTotal()">
            </td>
            <td style="padding: 10px 12px;">
                <input type="number" name="items[${rowIndex}][unit_cost]" class="form-input cost-input" min="0" step="1000" placeholder="Rp 0" required oninput="recalcGrandTotal()">
            </td>
            <td style="padding: 10px 12px; text-align: center;">
                <button type="button" onclick="removeItemRow(this)" style="background: none; border: none; color: #ef4444; font-size: 1.25rem; cursor: pointer;">&times;</button>
            </td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
        recalcGrandTotal();
    }

    function removeItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
            recalcGrandTotal();
        } else {
            alert('Minimal 1 item sepatu harus dicatat dalam transaksi.');
        }
    }

    function onProductSelect(selectElem, idx) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const defaultPrice = selectedOpt.getAttribute('data-purchase-price') || 0;
        const row = selectElem.closest('tr');
        const costInput = row.querySelector('.cost-input');
        if (costInput && (!costInput.value || costInput.value == 0)) {
            costInput.value = defaultPrice;
        }
        recalcGrandTotal();
    }

    function recalcGrandTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const cost = parseFloat(row.querySelector('.cost-input').value) || 0;
            total += (qty * cost);
        });
        document.getElementById('grandTotalDisplay').innerText = 'Rp ' + Number(total).toLocaleString('id-ID');
    }
</script>
@endsection
