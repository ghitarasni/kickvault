<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    /**
     * Tampilkan daftar transaksi pembelian / stock-in (Admin & Staff).
     */
    public function index(Request $request)
    {
        $purchases = Purchase::with(['supplier', 'user', 'items.product'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('purchase_number', 'like', "%{$q}%")
                        ->orWhereHas('supplier', function ($s) use ($q) {
                            $s->where('name', 'like', "%{$q}%");
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->whereDate('purchased_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->whereDate('purchased_at', '<=', $request->end_date);
            })
            ->latest('purchased_at')
            ->paginate(10)
            ->withQueryString();

        return view('purchases.index', compact('purchases'));
    }

    /**
     * Tampilkan formulir input penerimaan barang masuk (Stock-In).
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    /**
     * Simpan transaksi pembelian barang masuk ke gudang.
     * Menerapkan DB::transaction dan penambahan stok otomatis.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'        => ['required', 'exists:suppliers,id'],
            'purchased_at'       => ['required', 'date'],
            'notes'              => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
            'items.*.unit_cost'  => ['required', 'numeric', 'min:0'],
        ], [
            'supplier_id.required'        => 'Mitra supplier wajib dipilih.',
            'items.required'              => 'Minimal 1 item sepatu wajib dimasukkan.',
            'items.*.quantity.min'        => 'Jumlah barang masuk minimal 1 pasang per item.',
            'items.*.unit_cost.min'       => 'Harga beli per unit tidak boleh negatif.',
        ]);

        $user = Auth::user();

        $purchase = DB::transaction(function () use ($validated, $user) {
            $purchaseNumber = 'PO-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            $grandTotal = 0;

            // Buat header transaksi pembelian
            $purchase = Purchase::create([
                'supplier_id'     => $validated['supplier_id'],
                'user_id'         => $user->id,
                'purchase_number' => $purchaseNumber,
                'total'           => 0,
                'status'          => 'completed',
                'purchased_at'    => $validated['purchased_at'],
                'notes'           => $validated['notes'],
            ]);

            foreach ($validated['items'] as $itemData) {
                $product = Product::lockForUpdate()->findOrFail($itemData['product_id']);
                $qty = (int)$itemData['quantity'];
                $unitCost = (float)$itemData['unit_cost'];
                $subtotal = $qty * $unitCost;
                $grandTotal += $subtotal;

                // 1. Buat detail item
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $product->id,
                    'quantity'    => $qty,
                    'unit_cost'   => $unitCost,
                    'subtotal'    => $subtotal,
                ]);

                // 2. Tambah stok fisik produk & update harga beli acuan
                $product->increment('stock', $qty);
                if ($unitCost > 0) {
                    $product->update(['purchase_price' => $unitCost]);
                }

                // 3. Catat kartu pergerakan stok
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => $user->id,
                    'type'       => 'in',
                    'quantity'   => $qty,
                    'notes'      => "Barang Masuk ({$purchaseNumber}) dari Supplier: {$purchase->supplier->name}",
                ]);
            }

            // Update total di server
            $purchase->update(['total' => $grandTotal]);

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('success', "Nota Penerimaan Pembelian ({$purchase->purchase_number}) berhasil diproses ke inventaris.");
    }

    /**
     * Tampilkan nota pembelian.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'user', 'items.product.category']);
        return view('purchases.show', compact('purchase'));
    }

    /**
     * Batalkan nota transaksi pembelian (Khusus Admin).
     * Menerapkan pemulihan/pengurangan stok yang telah masuk secara aman.
     */
    public function cancel(Purchase $purchase)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak: Hanya Administrator yang berhak membatalkan nota transaksi.');
        }

        if ($purchase->status === 'cancelled') {
            return back()->with('error', 'Nota pembelian ini sudah dibatalkan sebelumnya.');
        }

        try {
            DB::transaction(function () use ($purchase) {
                // Periksa kecukupan stok seluruh item sebelum memotong
                foreach ($purchase->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item->product_id);
                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Gagal membatalkan: Sisa stok sepatu '{$product->name}' tersisa {$product->stock} pasang, tidak mencukupi untuk penarikan kembali {$item->quantity} pasang.");
                    }
                }

                // Potong kembali stok
                foreach ($purchase->items as $item) {
                    $product = Product::findOrFail($item->product_id);
                    $product->decrement('stock', $item->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id'    => Auth::id(),
                        'type'       => 'out',
                        'quantity'   => $item->quantity,
                        'notes'      => "Koreksi Pembatalan Nota Pembelian ({$purchase->purchase_number})",
                    ]);
                }

                $purchase->update(['status' => 'cancelled']);
            });

            return redirect()->route('purchases.show', $purchase)
                ->with('success', "Nota pembelian {$purchase->purchase_number} berhasil dibatalkan dan stok telah disesuaikan kembali.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
