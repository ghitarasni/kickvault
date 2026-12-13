<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    /**
     * Tampilkan Katalog Sepatu untuk Customer (Responsive Mobile & Desktop).
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with('category')->whereNull('deleted_at');

        // Pencarian berdasarkan nama produk atau SKU
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'stock':
                $query->orderBy('stock', 'desc');
                break;
            default:
                $query->latest('id');
                break;
        }

        $products = $query->paginate(8)->withQueryString();

        return view('catalog.index', compact('products', 'categories', 'sort'));
    }

    /**
     * Tampilkan detail produk sepatu.
     */
    public function show(Product $product)
    {
        $product->load('category');
        return view('catalog.show', compact('product'));
    }

    /**
     * Proses Checkout / Pembelian Sepatu oleh Customer.
     * Menerapkan: DB Transaction, lockForUpdate, Validasi Anti-Minus, dan Perhitungan Total Server-Side.
     */
    public function order(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'notes'      => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Pilihan produk tidak valid.',
            'quantity.required'   => 'Jumlah pesanan wajib diisi.',
            'quantity.min'        => 'Jumlah pembelian minimal 1 pasang sepatu.',
        ]);

        $user = Auth::user();

        try {
            $sale = DB::transaction(function () use ($validated, $user) {
                // Lock data produk untuk mencegah race condition pada sisa stok
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                if ($product->stock < $validated['quantity']) {
                    throw new \Exception("Maaf, stok sepatu '{$product->name}' tersisa {$product->stock} pasang, tidak mencukupi jumlah pembelian Anda ({$validated['quantity']} pasang).");
                }

                $unitPrice = $product->effective_selling_price;
                $subtotal = $unitPrice * $validated['quantity'];
                $total = $subtotal;

                // Nomor nota penjualan unik
                $saleNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                // 1. Buat Header Penjualan (Sale)
                $newSale = Sale::create([
                    'user_id'       => $user->id,
                    'sale_number'   => $saleNumber,
                    'total'         => $total,
                    'status'        => 'completed',
                    'sold_at'       => now(),
                    'customer_name' => $user->name,
                    'notes'         => $validated['notes'] ?: 'Pesanan Online Customer via Katalog KickVault',
                ]);

                // 2. Buat Detail Penjualan (SaleItem)
                SaleItem::create([
                    'sale_id'    => $newSale->id,
                    'product_id' => $product->id,
                    'quantity'   => $validated['quantity'],
                    'unit_price' => $unitPrice,
                    'subtotal'   => $subtotal,
                ]);

                // 3. Potong Stok Produk
                $product->decrement('stock', $validated['quantity']);

                // 4. Catat Pergerakan Stok Audit Log
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => $user->id,
                    'type'       => 'out',
                    'quantity'   => $validated['quantity'],
                    'notes'      => "Pesanan Online ({$saleNumber}) - Customer: {$user->name}",
                ]);

                return $newSale;
            });

            return redirect()->route('orders.show', $sale)
                ->with('success', "Selamat! Pembelian sepatu Anda berhasil dengan nomor nota {$sale->sale_number}. Terima kasih telah berbelanja di KickVault!");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
