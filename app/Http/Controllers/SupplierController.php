<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Tampilkan daftar supplier (Admin & Staff).
     */
    public function index()
    {
        $suppliers = Supplier::withCount(['products', 'purchases'])->orderBy('name')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Tampilkan form penambahan supplier (Admin).
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Simpan supplier baru (Admin).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'min:3', 'max:150'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'email'        => ['nullable', 'email', 'max:100'],
            'contact_info' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama mitra supplier wajib diisi.',
            'name.min'      => 'Nama supplier minimal 3 karakter.',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', "Mitra supplier '{$validated['name']}' berhasil didaftarkan.");
    }

    /**
     * Tampilkan formulir edit supplier (Admin).
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Perbarui data supplier (Admin).
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'min:3', 'max:150'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'email'        => ['nullable', 'email', 'max:100'],
            'contact_info' => ['nullable', 'string', 'max:255'],
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', "Data mitra supplier '{$supplier->name}' berhasil diperbarui.");
    }

    /**
     * Hapus supplier (Admin).
     * Menerapkan proteksi jika supplier masih memiliki histori transaksi pembelian.
     */
    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchases()->count() > 0) {
            return redirect()->route('suppliers.index')
                ->with('error', "Aturan Bisnis: Supplier '{$supplier->name}' tidak dapat dihapus karena memiliki rekam jejak nota pembelian.");
        }

        $name = $supplier->name;
        $supplier->products()->detach();
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', "Supplier '{$name}' berhasil dihapus.");
    }
}
