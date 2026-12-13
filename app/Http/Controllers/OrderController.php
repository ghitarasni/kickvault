<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Tampilkan Riwayat Pesanan (/my-orders).
     * Customer: Hanya nota miliknya.
     * Admin & Staff: Menampilkan semua pesanan.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Sale::with(['user', 'items.product'])->latest('sold_at');

        // Customer hanya dapat melihat nota miliknya sendiri
        if ($user->role === 'customer') {
            $query->where('user_id', $user->id);
        } else {
            // Admin & Staff dapat mencari berdasarkan nomor nota atau nama pembeli
            if ($request->filled('q')) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('sale_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->orWhereHas('user', function ($u) use ($q) {
                            $u->where('name', 'like', "%{$q}%")
                              ->orWhere('email', 'like', "%{$q}%");
                        });
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Tampilkan Detail Nota / Invoice Pesanan.
     */
    public function show(Sale $sale)
    {
        $user = Auth::user();

        // Customer DILARANG melihat nota milik customer lain
        if ($user->role === 'customer' && $sale->user_id !== $user->id) {
            abort(403, 'Akses ditolak: Anda hanya berhak melihat nota pesanan atas nama akun Anda.');
        }

        $sale->load(['user', 'items.product.category']);

        return view('orders.show', compact('sale'));
    }
}
