<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Tampilkan tabel inventaris master produk (Staff: Read-Only, Admin: Full Action).
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        // Whitelist sorting
        $allowedSort = ['id', 'name', 'selling_price', 'stock', 'sku', 'purchase_price'];
        $sort = in_array($request->sort, $allowedSort) ? $request->sort : 'id';
        $order = strtolower($request->order) === 'asc' ? 'asc' : 'desc';

        $products = Product::with(['category', 'suppliers'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->when($request->boolean('low_stock') || $request->low_stock === '1', function ($query) {
                $query->whereColumn('stock', '<=', 'minimum_stock');
            })
            ->orderBy($sort, $order)
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'categories', 'sort', 'order'));
    }

    /**
     * Tampilkan formulir penambahan master produk (Admin Saja).
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Simpan master produk baru ke basis data (Admin Saja).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'min:3', 'unique:products,name'],
            'sku'            => ['required', 'string', 'max:50', 'unique:products,sku'],
            'category_id'    => ['required', 'exists:categories,id'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price'  => ['required', 'numeric', 'min:0'],
            'stock'          => ['required', 'integer', 'min:0'],
            'minimum_stock'  => ['required', 'integer', 'min:0'],
            'suppliers'      => ['nullable', 'array'],
            'suppliers.*'    => ['exists:suppliers,id'],
            'image'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'name.min'               => 'Nama produk minimal 3 karakter.',
            'name.unique'            => 'Nama produk sudah terdaftar di sistem.',
            'sku.unique'             => 'Kode SKU sudah terdaftar. SKU harus unik.',
            'purchase_price.min'     => 'Harga beli tidak boleh bernilai negatif.',
            'selling_price.min'      => 'Harga jual tidak boleh bernilai negatif.',
            'stock.min'              => 'Stok fisik tidak boleh bernilai negatif.',
            'minimum_stock.min'      => 'Batas stok minimum tidak boleh bernilai negatif.',
            'image.max'              => 'Ukuran file gambar maksimal 3MB.',
        ]);

        $imagePath = 'default.jpg';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = 'shoe_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $imagePath);
        }

        DB::transaction(function () use ($validated, $imagePath) {
            $product = Product::create([
                'name'           => $validated['name'],
                'sku'            => strtoupper($validated['sku']),
                'category_id'    => $validated['category_id'],
                'purchase_price' => $validated['purchase_price'],
                'selling_price'  => $validated['selling_price'],
                'price'          => $validated['selling_price'], // backward compat
                'stock'          => $validated['stock'],
                'minimum_stock'  => $validated['minimum_stock'],
                'image_path'     => $imagePath,
            ]);

            if (!empty($validated['suppliers'])) {
                $product->suppliers()->sync($validated['suppliers']);
            }

            // Catat inisialisasi stok awal jika > 0
            if ((int)$validated['stock'] > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'type'       => 'in',
                    'quantity'   => $validated['stock'],
                    'notes'      => 'Inisialisasi stok awal pembukaan master produk',
                ]);
            }
        });

        return redirect()->route('products.index')
            ->with('success', "Master produk sepatu '{$validated['name']}' berhasil ditambahkan ke inventaris.");
    }

    /**
     * Tampilkan formulir edit produk sepatu (Admin Saja).
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $selectedSuppliers = $product->suppliers->pluck('id')->toArray();

        return view('products.edit', compact('product', 'categories', 'suppliers', 'selectedSuppliers'));
    }

    /**
     * Perbarui data master produk sepatu (Admin Saja).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'min:3', Rule::unique('products')->ignore($product->id)],
            'sku'            => ['required', 'string', 'max:50', Rule::unique('products')->ignore($product->id)],
            'category_id'    => ['required', 'exists:categories,id'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price'  => ['required', 'numeric', 'min:0'],
            'stock'          => ['required', 'integer', 'min:0'],
            'minimum_stock'  => ['required', 'integer', 'min:0'],
            'suppliers'      => ['nullable', 'array'],
            'suppliers.*'    => ['exists:suppliers,id'],
            'image'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = 'shoe_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $imagePath);
        }

        DB::transaction(function () use ($product, $validated, $imagePath) {
            $product->update([
                'name'           => $validated['name'],
                'sku'            => strtoupper($validated['sku']),
                'category_id'    => $validated['category_id'],
                'purchase_price' => $validated['purchase_price'],
                'selling_price'  => $validated['selling_price'],
                'price'          => $validated['selling_price'],
                'stock'          => $validated['stock'],
                'minimum_stock'  => $validated['minimum_stock'],
                'image_path'     => $imagePath,
            ]);

            $product->suppliers()->sync($validated['suppliers'] ?? []);
        });

        return redirect()->route('products.index')
            ->with('success', "Data produk sepatu '{$product->name}' berhasil diperbarui.");
    }

    /**
     * Tampilkan detail produk sepatu beserta audit pergerakan stok dan transaksi terkait (Staff & Admin).
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'suppliers',
            'stockMovements.user',
            'purchaseItems.purchase.supplier',
            'saleItems.sale.user',
        ]);

        return view('products.show', compact('product'));
    }

    /**
     * Hapus produk sepatu (Soft Delete - Khusus Admin Saja).
     * Melindungi histori transaksi namun menonaktifkan produk dari peredaran.
     */
    public function destroy(Product $product)
    {
        $name = $product->name;
        // Soft delete produk sesuai blueprint
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Produk '{$name}' berhasil diarsipkan (Soft Delete) dari inventaris aktif.");
    }
}
