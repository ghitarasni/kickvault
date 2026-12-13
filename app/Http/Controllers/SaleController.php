<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    /**
     * Tampilkan daftar transaksi penjualan kasir (Admin & Staff).
     */
    public function index(Request $request)
    {
        $sales = Sale::with(['user', 'items.product'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('sale_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->whereDate('sold_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->whereDate('sold_at', '<=', $request->end_date);
            })
            ->latest('sold_at')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    /**
     * Tampilkan form kasir penjualan offline (Admin & Staff).
     */
    public function create()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('sales.create', compact('products'));
    }

    /**
     * Proses transaksi penjualan kasir offline.
     * Menerapkan DB::transaction, lockForUpdate, validasi anti-minus, dan perhitungan total di server.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'      => ['nullable', 'string', 'max:100'],
            'notes'              => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
        ], [
            'items.required'       => 'Pilih minimal 1 produk sepatu yang akan dijual.',
            'items.*.quantity.min' => 'Jumlah sepatu yang dijual minimal 1 pasang per item.',
        ]);

        $user = Auth::user();

        try {
            $sale = DB::transaction(function () use ($validated, $user) {
                $saleNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));
                $grandTotal = 0;

                // 1. Buat Header Sale
                $sale = Sale::create([
                    'user_id'       => $user->id,
                    'sale_number'   => $saleNumber,
                    'total'         => 0,
                    'status'        => 'completed',
                    'sold_at'       => now(),
                    'customer_name' => $validated['customer_name'] ?: 'Pelanggan Walk-In Kasir',
                    'notes'         => $validated['notes'] ?: 'Penjualan Kasir Offline Gudang',
                ]);

                foreach ($validated['items'] as $itemData) {
                    $product = Product::lockForUpdate()->findOrFail($itemData['product_id']);
                    $qty = (int)$itemData['quantity'];

                    // Validasi stok fisik
                    if ($product->stock < $qty) {
                        throw new \Exception("Stok tidak mencukupi: Sepatu '{$product->name}' hanya tersisa {$product->stock} pasang, tidak dapat menjual {$qty} pasang.");
                    }

                    $unitPrice = $product->effective_selling_price;
                    $subtotal = $qty * $unitPrice;
                    $grandTotal += $subtotal;

                    // 2. Buat Detail Item
                    SaleItem::create([
                        'sale_id'    => $sale->id,
                        'product_id' => $product->id,
                        'quantity'   => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal'   => $subtotal,
                    ]);

                    // 3. Potong stok fisik produk
                    $product->decrement('stock', $qty);

                    // 4. Catat histori audit pergerakan stok
                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id'    => $user->id,
                        'type'       => 'out',
                        'quantity'   => $qty,
                        'notes'      => "Penjualan Kasir ({$saleNumber}) - Kasir: " . ($user->username ?: $user->name),
                    ]);
                }

                // 5. Update grand total nota
                $sale->update(['total' => $grandTotal]);

                return $sale;
            });

            return redirect()->route('sales.show', $sale)
                ->with('success', "Nota penjualan kasir ({$sale->sale_number}) berhasil diproses.");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Tampilkan detail nota penjualan kasir.
     */
    public function show(Sale $sale)
    {
        $sale->load(['user', 'items.product.category']);
        return view('sales.show', compact('sale'));
    }

    /**
     * Batalkan transaksi penjualan (Khusus Admin).
     * Menerapkan pemulihan (restore) stok produk secara otomatis.
     */
    public function cancel(Sale $sale)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak: Hanya Administrator yang berhak membatalkan nota transaksi penjualan.');
        }

        if ($sale->status === 'cancelled') {
            return back()->with('error', 'Nota penjualan ini sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($sale) {
            // Kembalikan seluruh stok item ke inventaris
            foreach ($sale->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                $product->increment('stock', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => Auth::id(),
                    'type'       => 'in',
                    'quantity'   => $item->quantity,
                    'notes'      => "Pemulihan Stok Pembatalan Nota Penjualan ({$sale->sale_number})",
                ]);
            }

            $sale->update(['status' => 'cancelled']);
        });

        return redirect()->route('sales.show', $sale)
            ->with('success', "Nota penjualan {$sale->sale_number} berhasil dibatalkan dan seluruh stok sepatu telah dipulihkan.");
    }
}
