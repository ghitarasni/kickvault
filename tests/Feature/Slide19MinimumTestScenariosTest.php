<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Slide19MinimumTestScenariosTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected Category $category;
    protected Supplier $supplier;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Administrator KickVault',
            'username' => 'admin',
            'email'    => 'admin@kickvault.test',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        $this->staff = User::create([
            'name'     => 'Staff Gudang',
            'username' => 'staff',
            'email'    => 'staff@kickvault.test',
            'password' => Hash::make('staff123'),
            'role'     => 'staff',
        ]);

        $this->category = Category::create(['name' => 'Running']);

        $this->supplier = Supplier::create([
            'name'  => 'PT Distributor Utama',
            'phone' => '08123456789',
            'email' => 'supplier@distributor.test',
        ]);

        $this->product = Product::create([
            'sku'            => 'SKU-RUN-001',
            'name'           => 'Nike Pegasus 40',
            'category_id'    => $this->category->id,
            'purchase_price' => 1200000,
            'selling_price'  => 1800000,
            'price'          => 1800000,
            'stock'          => 10,
            'minimum_stock'  => 3,
        ]);
    }

    /**
     * Skenario 1 (Slide 19 - Auth):
     * Guest tidak dapat membuka dashboard; password salah ditolak.
     */
    public function test_scenario_1_auth_guest_redirected_and_wrong_password_rejected(): void
    {
        // 1. Guest tidak dapat membuka dashboard
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');

        // 2. Password salah ditolak
        $loginFail = $this->post('/login', [
            'login'    => 'admin@kickvault.test',
            'password' => 'wrongpassword999',
        ]);
        $loginFail->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    /**
     * Skenario 2 (Slide 19 - Product):
     * SKU duplikat ditolak; harga negatif ditolak.
     */
    public function test_scenario_2_product_duplicate_sku_and_negative_price_rejected(): void
    {
        $this->actingAs($this->admin);

        // SKU duplikat ditolak
        $dupSkuResponse = $this->post('/products', [
            'sku'            => 'SKU-RUN-001', // sama dengan yang sudah ada
            'name'           => 'Sepatu Lainnya',
            'category_id'    => $this->category->id,
            'purchase_price' => 1000000,
            'selling_price'  => 1500000,
            'stock'          => 5,
            'minimum_stock'  => 2,
        ]);
        $dupSkuResponse->assertSessionHasErrors('sku');

        // Harga negatif ditolak
        $negPriceResponse = $this->post('/products', [
            'sku'            => 'SKU-NEW-999',
            'name'           => 'Sepatu Baru',
            'category_id'    => $this->category->id,
            'purchase_price' => -50000, // negatif
            'selling_price'  => 1500000,
            'stock'          => 5,
            'minimum_stock'  => 2,
        ]);
        $negPriceResponse->assertSessionHasErrors('purchase_price');
    }

    /**
     * Skenario 3 (Slide 19 - Purchase):
     * Pembelian sukses menambah stok sesuai kuantitas.
     */
    public function test_scenario_3_purchase_success_increments_stock(): void
    {
        $this->actingAs($this->staff);
        $initialStock = $this->product->stock; // 10

        $response = $this->post('/purchases', [
            'supplier_id'  => $this->supplier->id,
            'purchased_at' => now()->toDateString(),
            'notes'        => 'Pembelian stok masuk tambahan',
            'items'        => [
                [
                    'product_id' => $this->product->id,
                    'quantity'   => 5,
                    'unit_cost'  => 1200000,
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->product->refresh();
        $this->assertEquals($initialStock + 5, $this->product->stock); // 15
        $this->assertDatabaseHas('purchases', [
            'supplier_id' => $this->supplier->id,
            'status'      => 'completed',
        ]);
    }

    /**
     * Skenario 4 (Slide 19 - Sale):
     * Penjualan sukses mengurangi stok sesuai kuantitas.
     */
    public function test_scenario_4_sale_success_decrements_stock(): void
    {
        $this->actingAs($this->staff);
        $initialStock = $this->product->stock; // 10

        $response = $this->post('/sales', [
            'customer_name' => 'Budi Pembeli',
            'notes'         => 'Penjualan kasir offline',
            'items'         => [
                [
                    'product_id' => $this->product->id,
                    'quantity'   => 4,
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->product->refresh();
        $this->assertEquals($initialStock - 4, $this->product->stock); // 6
        $this->assertDatabaseHas('sales', [
            'customer_name' => 'Budi Pembeli',
            'status'        => 'completed',
        ]);
    }

    /**
     * Skenario 5 (Slide 19 - Insufficient Stock):
     * Penjualan dengan stok tidak cukup ditolak tanpa perubahan data.
     */
    public function test_scenario_5_insufficient_stock_rejected_without_data_change(): void
    {
        $this->actingAs($this->staff);
        $initialStock = $this->product->stock; // 10

        // Mencoba beli 50 pasang (stok cuma 10)
        $response = $this->post('/sales', [
            'customer_name' => 'Pembeli Rakus',
            'items'         => [
                [
                    'product_id' => $this->product->id,
                    'quantity'   => 50,
                ],
            ],
        ]);

        $response->assertSessionHas('error');
        $this->product->refresh();
        $this->assertEquals($initialStock, $this->product->stock); // tetap 10
        $this->assertDatabaseMissing('sales', [
            'customer_name' => 'Pembeli Rakus',
        ]);
    }

    /**
     * Skenario 6 (Slide 19 - Atomicity):
     * Jika satu item transaksi gagal, seluruh transaksi rollback.
     */
    public function test_scenario_6_atomicity_transaction_rollback_if_any_item_fails(): void
    {
        $this->actingAs($this->staff);

        $productA = $this->product; // stok 10
        $productB = Product::create([
            'sku'            => 'SKU-RUN-002',
            'name'           => 'Adidas Ultraboost',
            'category_id'    => $this->category->id,
            'purchase_price' => 1500000,
            'selling_price'  => 2200000,
            'price'          => 2200000,
            'stock'          => 2, // hanya 2 pasang
            'minimum_stock'  => 1,
        ]);

        // Transaksi dengan 2 item: item 1 valid (beli 3 dari 10), item 2 gagal (beli 10 dari 2)
        $response = $this->post('/sales', [
            'customer_name' => 'Pelanggan Multi Item',
            'items'         => [
                [
                    'product_id' => $productA->id,
                    'quantity'   => 3,
                ],
                [
                    'product_id' => $productB->id,
                    'quantity'   => 10, // Melebihi stok productB (stok cuma 2)
                ],
            ],
        ]);

        $response->assertSessionHas('error');

        // Pastikan atomik: stok productA TIDAK terpotong karena seluruh transaksi di-rollback
        $productA->refresh();
        $productB->refresh();
        $this->assertEquals(10, $productA->stock);
        $this->assertEquals(2, $productB->stock);

        // Header sale dan detail sale tidak tersimpan
        $this->assertDatabaseMissing('sales', [
            'customer_name' => 'Pelanggan Multi Item',
        ]);
    }

    /**
     * Skenario 7 (Slide 19 - Authorization):
     * Staff tidak dapat mengakses fungsi Admin.
     */
    public function test_scenario_7_authorization_staff_cannot_access_admin_functions(): void
    {
        $this->actingAs($this->staff);

        // 1. Staff dilarang mengelola pengguna (CRUD users)
        $responseUsers = $this->get('/users');
        $responseUsers->assertStatus(403);

        // 2. Staff dilarang menambah produk
        $responseCreateProduct = $this->get('/products/create');
        $responseCreateProduct->assertStatus(403);

        // 3. Staff dilarang membatalkan nota transaksi
        $sale = Sale::create([
            'user_id'     => $this->staff->id,
            'sale_number' => 'INV-TEST-001',
            'total'       => 100000,
            'status'      => 'completed',
            'sold_at'     => now(),
        ]);
        $responseCancel = $this->post("/sales/{$sale->id}/cancel");
        $responseCancel->assertStatus(403);
    }

    /**
     * Skenario 8 (Slide 19 - Search):
     * Filter dan pagination menghasilkan data yang sesuai.
     */
    public function test_scenario_8_search_filter_and_pagination(): void
    {
        $this->actingAs($this->admin);

        // Cari berdasarkan nama
        $searchResponse = $this->get('/products?q=Pegasus');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Nike Pegasus 40');

        // Cari keyword tidak ada
        $searchNotFound = $this->get('/products?q=PumaNonExistent');
        $searchNotFound->assertStatus(200);
        $searchNotFound->assertDontSee('Nike Pegasus 40');

        // Filter kategori
        $filterCategory = $this->get("/products?category={$this->category->id}");
        $filterCategory->assertStatus(200);
        $filterCategory->assertSee('Nike Pegasus 40');

        // Filter stok menipis (low_stock=1)
        $filterLowStock = $this->get('/products?low_stock=1');
        $filterLowStock->assertStatus(200);
        // Pegasus stok 10, min 3 -> bukan low stock, jadi tidak muncul di low_stock=1
        $filterLowStock->assertDontSee('Nike Pegasus 40');
    }
}
