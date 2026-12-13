<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes: KickVault (Footwear Distribution & Inventory System)
| Sesuai System Blueprint (Role: Admin, Staff, Customer)
|--------------------------------------------------------------------------
*/

// Root Redirect Sesuai Sesi dan Role
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'customer') {
            return redirect()->route('catalog.index');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Autentikasi Pengguna & Pendaftaran Customer
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // 1. Modul Customer & Umum (Akses Terbuka)
    // ==========================================
    // Katalog Sepatu (Tampilan Mobile & Responsif) - Akses Utama Customer
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::post('/catalog/order', [CatalogController::class, 'order'])->name('catalog.order');

    // Riwayat Pesanan: Customer hanya nota miliknya, Admin & Staff semua nota
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{sale}', [OrderController::class, 'show'])->name('orders.show');

    // ==========================================
    // 2. Modul Operasional Gudang & Inventaris
    // (Khusus Admin & Staff - Customer 403 Forbidden)
    // ==========================================
    Route::middleware('staff')->group(function () {
        // Dasbor Metrik Operasional & Manajerial
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Produk Sepatu (Read-Only & Detail untuk Staff)
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');

        // Kategori & Supplier (Read-Only untuk Staff)
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');

        // Transaksi Pembelian / Stock-In (Input Barang Masuk - Staff & Admin)
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');

        // Transaksi Penjualan / Kasir Offline (Input Penjualan Kasir - Staff & Admin)
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');

        // Rute Kompatibilitas Mutasi Stok
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/in', [StockController::class, 'createIn'])->name('stock.in');
        Route::post('/stock/in', [StockController::class, 'storeIn'])->name('stock.in.post');
        Route::get('/stock/out', [StockController::class, 'createOut'])->name('stock.out');
        Route::post('/stock/out', [StockController::class, 'storeOut'])->name('stock.out.post');
    });

    // ==========================================
    // 3. Modul Khusus Administrator
    // (Admin Saja - Staff & Customer 403 Forbidden)
    // ==========================================
    Route::middleware('admin')->group(function () {
        // Master Produk Sepatu (Tambah, Ubah, Soft Delete)
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Kategori Sepatu (Tambah, Ubah, Hapus)
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Supplier (Tambah, Ubah, Hapus)
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

        // Pembatalan Nota Transaksi (Memulihkan / Menyesuaikan Stok Otomatis)
        Route::post('/purchases/{purchase}/cancel', [PurchaseController::class, 'cancel'])->name('purchases.cancel');
        Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');

        // Manajemen Akun Pengguna
        Route::resource('users', UserController::class);
    });
});
