<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan Dasbor Metrik Sesuai Hak Akses Role (Admin vs Staff).
     * Customer ditolak (403 Forbidden) sesuai matriks blueprint.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'customer') {
            abort(403, 'Akses ditolak: Akun Customer tidak memiliki izin mengakses halaman dasbor metrik.');
        }

        $isAdmin = $user->role === 'admin';

        // 1. Metrik Umum & Operasional Stok (Staff & Admin)
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock', 'asc')
            ->get();
        $lowStockCount = $lowStockProducts->count();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest('id')
            ->limit(6)
            ->get();

        // Metrik Agregat Transaksi & Penjualan (Slide 18)
        $totalSalesCount = Sale::where('status', 'completed')->count();
        $totalPurchasesCount = Purchase::where('status', 'completed')->count();
        $totalTransactionsCount = $totalSalesCount + $totalPurchasesCount;
        $todaySales = Sale::where('status', 'completed')->whereDate('sold_at', today())->sum('total');
        $monthSales = Sale::where('status', 'completed')->whereYear('sold_at', now()->year)->whereMonth('sold_at', now()->month)->sum('total');

        // 2. Metrik Finansial & Manajerial Khusus Administrator
        $totalOmzet = 0;
        $totalAset = 0;
        $totalPurchases = 0;
        $totalSuppliers = 0;
        $recentSales = collect();
        $recentPurchases = collect();

        if ($isAdmin) {
            // Total Omzet dari seluruh transaksi penjualan yang completed
            $totalOmzet = Sale::where('status', 'completed')->sum('total');

            // Total Nilai Aset Stok (stok * harga beli)
            $totalAset = Product::selectRaw('SUM(stock * purchase_price) as val')->value('val') ?? 0;

            // Total Pengeluaran Pembelian
            $totalPurchases = Purchase::where('status', 'completed')->sum('total');

            $totalSuppliers = Supplier::count();

            $recentSales = Sale::with(['user', 'items.product'])
                ->latest('sold_at')
                ->limit(5)
                ->get();

            $recentPurchases = Purchase::with(['supplier', 'user', 'items.product'])
                ->latest('purchased_at')
                ->limit(5)
                ->get();
        }

        return view('dashboard', compact(
            'isAdmin',
            'totalProducts',
            'totalStock',
            'lowStockProducts',
            'lowStockCount',
            'recentMovements',
            'totalSalesCount',
            'totalPurchasesCount',
            'totalTransactionsCount',
            'todaySales',
            'monthSales',
            'totalOmzet',
            'totalAset',
            'totalPurchases',
            'totalSuppliers',
            'recentSales',
            'recentPurchases'
        ));
    }
}
