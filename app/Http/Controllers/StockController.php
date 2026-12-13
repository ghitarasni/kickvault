<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Tampilkan riwayat pergerakan stok (In & Out).
     */
    public function index(Request $request)
    {
        $movements = StockMovement::with(['product', 'user'])
            ->when($request->type, function ($query, $type) {
                if (in_array($type, ['in', 'out'])) {
                    $query->where('type', $type);
                }
            })
            ->when($request->q, function ($query, $q) {
                $query->whereHas('product', function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                })->orWhereHas('user', function ($sub) use ($q) {
                    $sub->where('username', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('stock.index', compact('movements'));
    }

    /**
     * Formulir Barang Masuk (Stok In).
     */
    public function createIn(Request $request)
    {
        $products = Product::orderBy('name')->get();
        $selectedProductId = (int)$request->product_id;

        return view('stock.in', compact('products', 'selectedProductId'));
    }

    /**
     * Proses Transaksi Barang Masuk (Database Transaction).
     */
    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.min' => 'Jumlah barang masuk minimal 1 pasang.',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $product->increment('stock', $validated['quantity']);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id'    => auth()->id(),
                'type'       => 'in',
                'quantity'   => $validated['quantity'],
                'notes'      => $validated['notes'] ?: 'Penerimaan stok masuk gudang',
            ]);
        });

        return redirect()->route('stock.index')
            ->with('success', "Transaksi stok masuk sebanyak {$validated['quantity']} pasang berhasil diproses.");
    }

    /**
     * Formulir Barang Keluar (Stok Out).
     */
    public function createOut(Request $request)
    {
        $products = Product::orderBy('name')->get();
        $selectedProductId = (int)$request->product_id;

        return view('stock.out', compact('products', 'selectedProductId'));
    }

    /**
     * Proses Transaksi Barang Keluar (Database Transaction & Validasi Anti-Minus).
     */
    public function storeOut(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.min' => 'Jumlah barang keluar minimal 1 pasang.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                if ($validated['quantity'] > $product->stock) {
                    throw new \Exception("Jumlah barang keluar ({$validated['quantity']} pasang) melebihi sisa stok fisik yang tersedia ({$product->stock} pasang). Transaksi dibatalkan.");
                }

                $product->decrement('stock', $validated['quantity']);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'type'       => 'out',
                    'quantity'   => $validated['quantity'],
                    'notes'      => $validated['notes'] ?: 'Pengeluaran penjualan atau distribusi pesanan',
                ]);
            });

            return redirect()->route('stock.index')
                ->with('success', "Pengeluaran stok sebanyak {$validated['quantity']} pasang berhasil diproses.");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
