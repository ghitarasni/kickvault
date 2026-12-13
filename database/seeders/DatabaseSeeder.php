<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna 3 Role (Admin, Staff, Customer) Sesuai Blueprint
        $admin = User::updateOrCreate(
            ['email' => 'admin@kickvault.test'],
            [
                'username' => 'admin',
                'name'     => 'Administrator KickVault',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@kickvault.test'],
            [
                'username' => 'staff',
                'name'     => 'Staff Operasional Gudang',
                'password' => Hash::make('staff123'),
                'role'     => 'staff',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@kickvault.test'],
            [
                'username' => 'customer',
                'name'     => 'Budi Customer Footwear',
                'password' => Hash::make('customer123'),
                'role'     => 'customer',
            ]
        );

        // 2. Kategori Sepatu Branded
        $catSneakers = Category::firstOrCreate(['name' => 'Sneakers']);
        $catRunning  = Category::firstOrCreate(['name' => 'Running']);
        $catCasual   = Category::firstOrCreate(['name' => 'Casual & Lifestyle']);
        $catBball    = Category::firstOrCreate(['name' => 'Basketball']);
        $catSkate    = Category::firstOrCreate(['name' => 'Skateboarding']);

        // 3. Mitra Supplier / Distributor Resmi
        $supNike = Supplier::firstOrCreate(
            ['name' => 'PT Mitra Sepatu Indonesia (Official Nike & Jordan Distributor)'],
            [
                'phone'        => '0812-9988-7766',
                'email'        => 'supply@mitrasepatu.co.id',
                'contact_info' => '0812-9988-7766 | supply@mitrasepatu.co.id',
            ]
        );

        $supAdidas = Supplier::firstOrCreate(
            ['name' => 'CV Global Footwear (Adidas & Puma Authorized Supplier)'],
            [
                'phone'        => '0813-2233-4455',
                'email'        => 'order@globalfootwear.com',
                'contact_info' => '0813-2233-4455 | order@globalfootwear.com',
            ]
        );

        $supNB = Supplier::firstOrCreate(
            ['name' => 'PT Gaya Langkah Nusantara (New Balance & Asics Partner)'],
            [
                'phone'        => '0815-5544-3322',
                'email'        => 'contact@gayanusantara.id',
                'contact_info' => '0815-5544-3322 | contact@gayanusantara.id',
            ]
        );

        // 4. Koleksi Produk Sepatu Branded Original Sesuai Struktur Blueprint
        $productsData = [
            [
                'sku'            => 'PRD-001',
                'name'           => 'Nike Air Jordan 1 Retro High OG',
                'category_id'    => $catSneakers->id,
                'purchase_price' => 2100000.00,
                'selling_price'  => 2850000.00,
                'price'          => 2850000.00,
                'stock'          => 8,
                'minimum_stock'  => 5,
                'image_path'     => 'jordan_1_high.jpg',
                'suppliers'      => [$supNike->id],
            ],
            [
                'sku'            => 'PRD-002',
                'name'           => 'Adidas Samba OG Cloud White',
                'category_id'    => $catCasual->id,
                'purchase_price' => 1350000.00,
                'selling_price'  => 1800000.00,
                'price'          => 1800000.00,
                'stock'          => 15,
                'minimum_stock'  => 5,
                'image_path'     => 'adidas_samba.jpg',
                'suppliers'      => [$supAdidas->id],
            ],
            [
                'sku'            => 'PRD-003',
                'name'           => 'New Balance 550 White Green',
                'category_id'    => $catCasual->id,
                'purchase_price' => 1450000.00,
                'selling_price'  => 1950000.00,
                'price'          => 1950000.00,
                'stock'          => 10,
                'minimum_stock'  => 5,
                'image_path'     => 'new_balance_550.jpg',
                'suppliers'      => [$supNB->id],
            ],
            [
                'sku'            => 'PRD-004',
                'name'           => 'Converse Chuck 70 Vintage High',
                'category_id'    => $catCasual->id,
                'purchase_price' => 750000.00,
                'selling_price'  => 999000.00,
                'price'          => 999000.00,
                'stock'          => 20,
                'minimum_stock'  => 5,
                'image_path'     => 'converse_chuck_70.jpg',
                'suppliers'      => [$supNike->id],
            ],
            [
                'sku'            => 'PRD-005',
                'name'           => 'Puma Suede Classic XXI Black',
                'category_id'    => $catSneakers->id,
                'purchase_price' => 950000.00,
                'selling_price'  => 1299000.00,
                'price'          => 1299000.00,
                'stock'          => 12,
                'minimum_stock'  => 5,
                'image_path'     => 'puma_suede_black.jpg',
                'suppliers'      => [$supAdidas->id],
            ],
            [
                'sku'            => 'PRD-006',
                'name'           => 'Asics Gel-Kayano 14 Metallic',
                'category_id'    => $catRunning->id,
                'purchase_price' => 1800000.00,
                'selling_price'  => 2399000.00,
                'price'          => 2399000.00,
                'stock'          => 4,
                'minimum_stock'  => 5,
                'image_path'     => 'asics_gel_kayano.jpg',
                'suppliers'      => [$supNB->id],
            ],
            [
                'sku'            => 'PRD-007',
                'name'           => 'Vans Old Skool Classic Skate',
                'category_id'    => $catSkate->id,
                'purchase_price' => 650000.00,
                'selling_price'  => 899000.00,
                'price'          => 899000.00,
                'stock'          => 25,
                'minimum_stock'  => 5,
                'image_path'     => 'vans_old_skool.jpg',
                'suppliers'      => [$supNB->id],
            ],
            [
                'sku'            => 'PRD-008',
                'name'           => 'Nike Dunk Low Retro Panda',
                'category_id'    => $catSneakers->id,
                'purchase_price' => 1250000.00,
                'selling_price'  => 1699000.00,
                'price'          => 1699000.00,
                'stock'          => 9,
                'minimum_stock'  => 5,
                'image_path'     => 'nike_dunk_panda.jpg',
                'suppliers'      => [$supNike->id],
            ],
        ];

        $seededProducts = [];
        foreach ($productsData as $item) {
            $suppliersList = $item['suppliers'];
            unset($item['suppliers']);

            $product = Product::updateOrCreate(['sku' => $item['sku']], $item);
            $product->suppliers()->sync($suppliersList);
            $seededProducts[] = $product;

            // Catat pergerakan stok awal
            StockMovement::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'type'       => 'in',
                    'quantity'   => $product->stock,
                ],
                [
                    'user_id'    => $admin->id,
                    'notes'      => 'Inisialisasi stok awal sistem KickVault',
                ]
            );
        }

        // 5. Seeding Contoh Transaksi Pembelian (Purchase / Stock-In)
        $firstProduct = $seededProducts[0];
        $purchase = Purchase::firstOrCreate(
            ['purchase_number' => 'PO-20261020-0001'],
            [
                'supplier_id'  => $supNike->id,
                'user_id'      => $admin->id,
                'total'        => $firstProduct->purchase_price * 5,
                'status'       => 'completed',
                'purchased_at' => now()->subDays(2),
                'notes'        => 'Restock batch pertama Nike Air Jordan',
            ]
        );

        PurchaseItem::firstOrCreate(
            [
                'purchase_id' => $purchase->id,
                'product_id'  => $firstProduct->id,
            ],
            [
                'quantity'  => 5,
                'unit_cost' => $firstProduct->purchase_price,
                'subtotal'  => $firstProduct->purchase_price * 5,
            ]
        );

        // 6. Seeding Contoh Transaksi Penjualan Customer (Sale / Stock-Out)
        $secondProduct = $seededProducts[1];
        $sale = Sale::firstOrCreate(
            ['sale_number' => 'INV-20261021-0001'],
            [
                'user_id'       => $customer->id,
                'total'         => $secondProduct->selling_price * 1,
                'status'        => 'completed',
                'sold_at'       => now()->subDay(),
                'customer_name' => $customer->name,
                'notes'         => 'Pembelian customer online via katalog KickVault',
            ]
        );

        SaleItem::firstOrCreate(
            [
                'sale_id'    => $sale->id,
                'product_id' => $secondProduct->id,
            ],
            [
                'quantity'   => 1,
                'unit_price' => $secondProduct->selling_price,
                'subtotal'   => $secondProduct->selling_price * 1,
            ]
        );
    }
}
