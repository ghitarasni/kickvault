# 🏛️ KickVault - Footwear Distribution & Inventory Management System
> **UTS Integrated Laravel Project — Web Programming 2**  
> Sistem Manajemen Distribusi Sepatu, Inventaris Fisik Gudang & Penjualan Terintegrasi  
> Berbasis **Laravel 12**, **MySQL**, **Eloquent ORM**, dan **Role-Based Access Control (RBAC)**.

---

## 1. Project Overview (Ringkasan Proyek)

**KickVault** adalah aplikasi web bisnis terintegrasi yang dirancang untuk mengatasi permasalahan pencatatan manual pada usaha distribusi sepatu, antara lain:
- **Inkonsistensi Stok**: Stok fisik gudang tidak sinkron dengan riwayat mutasi barang masuk dan keluar.
- **Risiko Overselling**: Produk yang sudah habis atau stoknya tidak cukup masih bisa terjual.
- **Ketertelusuran Rendah**: Sulit melacak siapa operator yang menerbitkan nota pembelian atau penjualan.
- **Keamanan Hak Akses**: Kebutuhan pemisahan kewenangan yang tegas antara Administrator/Owner, Staff Gudang, dan Customer.
- **Ketiadaan Visibilitas**: Pemilik bisnis membutuhkan ringkasan metrik omzet, valuasi modal inventaris, dan peringatan stok menipis secara aktual (*real-time*).

Sistem ini dibangun dengan mematuhi prinsip arsitektur Laravel MVC, transaksi database atomik (`DB::transaction` & `lockForUpdate`), integritas referensial MySQL, serta proteksi keamanan di level server (*server-side authorization*).

---

## 2. Requirements & Prasyarat Sistem

Pastikan lingkungan lokal telah memenuhi prasyarat berikut:
- **PHP**: Versi `>= 8.2` (ekstensi aktif: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- **Basis Data**: **MySQL `>= 5.7`** atau **MariaDB `>= 10.4`** (tersedia via XAMPP, Laragon, Docker, atau MySQL Server mandiri)
- **Composer**: Versi `>= 2.2`
- **Web Browser**: Versi modern (Google Chrome, Firefox, Edge, Safari)

---

## 3. Installation (Panduan Instalasi Langkah demi Langkah)

Sistem telah diuji dan menjamin *reproducibility* pada environment yang bersih (*clean setup* sesuai Slide 21):

### Langkah 1: Clone Repository & Masuk ke Direktori
```bash
git clone <url-repositor->
cd iventory-laravel
```

### Langkah 2: Install Dependensi PHP
```bash
composer install
```

### Langkah 3: Konfigurasi Environment File
Salin template konfigurasi `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
*Di Windows PowerShell:*
```powershell
Copy-Item .env.example .env
```

### Langkah 4: Generate Application Key
```bash
php artisan key:generate
```

### Langkah 5: Buat Database MySQL & Jalankan Migrasi + Seeding
Pastikan service MySQL Anda telah berjalan (misal: aktifkan MySQL di XAMPP Control Panel). Buat database bernama `kickvault_db`, lalu jalankan:
```bash
php artisan migrate:fresh --seed
```

### Langkah 6: Jalankan Server Aplikasi
```bash
php artisan serve
```
Aplikasi dapat diakses melalui browser pada: **`http://localhost:8000`**

---

## 4. Environment Setup (Konfigurasi Basis Data MySQL)

Konfigurasi database pada berkas `.env` wajib menggunakan driver **MySQL**:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kickvault_db
DB_USERNAME=root
DB_PASSWORD=
```

> [!NOTE]
> Database `kickvault_db` akan terisi otomatis dengan tabel skema relasional, indeks kunci asing (*foreign key constraints*), dan data awal realistis (*seeder*) saat menjalankan perintah `migrate:fresh --seed`.

---

## 5. Migration & Struktur Basis Data Minimal

Sistem mengimplementasikan skema relasional minimal yang terdiri dari 8 entitas inti sesuai spesifikasi blueprint:

1. **`users`**: `id` (PK), `name`, `username`, `email` (unique), `password` (hashed), `role` (`admin`, `staff`, `customer`).
2. **`categories`**: `id` (PK), `name` (unique).
3. **`suppliers`**: `id` (PK), `name`, `phone`, `email`, `contact_info`.
4. **`products`**: `id` (PK), `category_id` (FK), `sku` (unique), `name`, `purchase_price`, `selling_price`, `stock`, `minimum_stock`, `image_path`, `deleted_at` (SoftDeletes).
5. **`purchases`**: `id` (PK), `supplier_id` (FK), `user_id` (FK), `purchase_number` (unique), `total`, `status` (`completed`, `cancelled`), `purchased_at`, `notes`.
6. **`purchase_items`**: `id` (PK), `purchase_id` (FK), `product_id` (FK), `quantity`, `unit_cost`, `subtotal`.
7. **`sales`**: `id` (PK), `user_id` (FK), `sale_number` (unique), `total`, `status` (`completed`, `cancelled`), `sold_at`, `customer_name`, `notes`.
8. **`sale_items`**: `id` (PK), `sale_id` (FK), `product_id` (FK), `quantity`, `unit_price`, `subtotal`.
*(Tabel pendukung internal: `stock_movements` untuk audit kartu mutasi stok).*

---

## 6. Kredensial Pengguna Demo (Tanpa Data Pribadi Asli)

Seluruh akun demo telah di-seed secara otomatis dan siap digunakan untuk pengujian peran:

| Peran (Role) | Username / Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Administrator / Owner** | `admin` / `admin@kickvault.test` | `admin123` | Akses penuh dashboard eksekutif, valuasi aset, omzet, CRUD Master Sepatu/Kategori/Supplier, pembatalan nota, & manajemen akun pengguna. |
| **Staff Gudang** | `staff` / `staff@kickvault.test` | `staff123` | Dashboard operasional fisik gudang, katalog inventaris *read-only* + detail, input penerimaan barang masuk (PO), dan penjualan kasir offline toko. |
| **Customer** | `customer` / `customer@kickvault.test` | `customer123` | Antarmuka katalog sepatu mobile-first, pemesanan online mandiri, dan riwayat pesanan pribadi (`/my-orders`). |

---

## 7. Fitur & Matriks Kepatuhan Hak Akses (RBAC)

Otorisasi ditegakkan ketat di level server (*Server-Side Middleware* & *Controller Authorization*). Akses rute yang tidak sah menghasilkan respon **`403 Forbidden`**:

| Rute / Modul Endpoint | Administrator | Staff Gudang | Customer |
| :--- | :---: | :---: | :---: |
| **Autentikasi (`/login`, `/register`, `/logout`)** | ✅ Akses | ✅ Akses | ✅ Akses |
| **Katalog Sepatu (`/catalog`)** | ✅ Akses | ✅ Akses | ✅ Akses Utama |
| **Riwayat Pesanan (`/my-orders`)** | ✅ Rekap Semua | ✅ Rekap Semua | ✅ Hanya nota miliknya |
| **Dashboard Metrik Agregat (`/dashboard`)** | ✅ Omzet, Aset, Finansial | ✅ Operasional Stok Fisik | ❌ `403 Forbidden` |
| **Daftar Master Sepatu (`/products`)** | ✅ Lengkap + Harga Beli | 👁️ Lihat Stok & Jual | ❌ `403 Forbidden` |
| **Detail Master Sepatu (`/products/{id}`)** | ✅ Lengkap + Kartu Stok | 👁️ Detail + Kartu Stok | ❌ `403 Forbidden` |
| **Tambah / Edit / Hapus Sepatu** | ✅ Tambah/Ubah/SoftDelete | ❌ `403 Forbidden` | ❌ `403 Forbidden` |
| **Kelola Kategori & Supplier** | ✅ CRUD Lengkap | 👁️ Hanya Lihat | ❌ `403 Forbidden` |
| **Pembelian / Stock-In (`/purchases`)** | ✅ Buat & Batalkan Nota | ✅ Input Penerimaan | ❌ `403 Forbidden` |
| **Penjualan Kasir (`/sales`)** | ✅ Buat & Batalkan Nota | ✅ Input Penjualan Kasir | ❌ `403 Forbidden` |
| **Kelola Akun Pengguna (`/users`)** | ✅ CRUD User & Role | ❌ `403 Forbidden` | ❌ `403 Forbidden` |

### Aturan Bisnis & Integritas Data (Business Rules):
1. **Perhitungan Total di Sisi Server**: Nilai subtotal dan grand total dihitung murni di server mengacu pada basis data; input manipulatif dari browser ditolak.
2. **Pencegahan Overselling & Anti-Minus**: Sistem memvalidasi stok tersedia sebelum mengurangi stok. Transaksi yang meminta kuantitas lebih dari sisa fisik akan dibatalkan seketika dengan pesan kesalahan yang jelas.
3. **Database Transaction & Concurrency Control**: Header nota, detail item, dan perubahan stok dieksekusi dalam `DB::transaction()` dengan `lockForUpdate()` untuk mencegah *race condition*.
4. **Aturan Pembatalan Nota Konsisten**:
   - Pembatalan Nota Penjualan oleh Admin akan memulihkan (*restore*) stok produk ke gudang secara otomatis.
   - Pembatalan Nota Pembelian oleh Admin memvalidasi kecukupan sisa stok fisik sebelum memotong kembali barang yang ditarik.
5. **Soft Delete Produk**: Penghapusan master sepatu menggunakan `SoftDeletes` (`deleted_at`), sehingga integritas histori penjualan dan pembelian masa lalu tetap utuh.

---

## 8. Entity-Relationship Diagram (ERD) & Relasi Eloquent

### Visualisasi Skema Basis Data (Mermaid ERD):
```mermaid
erDiagram
    users ||--o{ purchases : "creates"
    users ||--o{ sales : "processes"
    categories ||--o{ products : "categorizes"
    suppliers ||--o{ purchases : "supplies"
    suppliers }o--o{ products : "supplies (via product_supplier)"
    products ||--o{ purchase_items : "included_in"
    products ||--o{ sale_items : "included_in"
    products ||--o{ stock_movements : "tracked_in"
    purchases ||--|{ purchase_items : "contains"
    sales ||--|{ sale_items : "contains"

    users {
        bigint id PK
        string name
        string username
        string email UK
        string password
        enum role "admin, staff, customer"
        datetime created_at
    }

    categories {
        bigint id PK
        string name UK
        datetime created_at
    }

    suppliers {
        bigint id PK
        string name
        string phone
        string email
        text contact_info
        datetime created_at
    }

    products {
        bigint id PK
        bigint category_id FK
        string sku UK
        string name
        decimal purchase_price
        decimal selling_price
        int stock
        int minimum_stock
        string image_path
        datetime deleted_at
    }

    purchases {
        bigint id PK
        bigint supplier_id FK
        bigint user_id FK
        string purchase_number UK
        decimal total
        enum status "completed, cancelled"
        datetime purchased_at
        text notes
    }

    purchase_items {
        bigint id PK
        bigint purchase_id FK
        bigint product_id FK
        int quantity
        decimal unit_cost
        decimal subtotal
    }

    sales {
        bigint id PK
        bigint user_id FK
        string sale_number UK
        decimal total
        enum status "completed, cancelled"
        datetime sold_at
        string customer_name
        text notes
    }

    sale_items {
        bigint id PK
        bigint sale_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
    }
```

### Penjelasan Relasi Eloquent (Sesuai Slide 10):
- **`Category hasMany Product`** & **`Product belongsTo Category`**: Satu kategori mengelompokkan banyak seri sepatu. Foreign key `category_id` berada pada tabel `products`.
- **`Supplier hasMany Purchase`** & **`Purchase belongsTo Supplier`**: Satu pemasok dapat menerima banyak pesanan pembelian (*Purchase Orders*).
- **`Purchase hasMany PurchaseItem`** & **`PurchaseItem belongsTo Purchase`**: Header transaksi pembelian menampung banyak item detail.
- **`Product hasMany PurchaseItem`** & **`PurchaseItem belongsTo Product`**: Setiap baris detail pembelian mereferensikan satu produk sepatu.
- **`User hasMany Sale`** & **`Sale belongsTo User`**: Pengguna (kasir/staf/customer) memiliki relasi satu ke banyak dengan transaksi penjualan.
- **`Sale hasMany SaleItem`** & **`SaleItem belongsTo Sale`**: Header transaksi penjualan menampung banyak baris sepatu yang dibeli.
- **`Product hasMany SaleItem`** & **`SaleItem belongsTo Product`**: Setiap detail item penjualan mereferensikan satu produk sepatu.
- **Eager Loading Anti-N+1**: Seluruh query daftar menggunakan `with(['category', 'suppliers', ...])` untuk mencegah *N+1 query problem*.

---

## 9. Automated Testing (Verifikasi 8 Skenario Slide 19)

Proyek dilengkapi dengan rangkaian pengujian otomatis (*automated unit & feature testing*) yang mencakup 23 test case dengan 64 assertions, secara khusus memverifikasi **8 Skenario Minimal Sesuai Slide 19**:

```powershell
php artisan test
```

### Rangkuman Pemenuhan Skenario Pengujian:
| No. | Skenario Slide 19 | Nama Test Method | Status |
| :---: | :--- | :--- | :---: |
| 1 | **Auth** | `test_scenario_1_auth_guest_redirected_and_wrong_password_rejected` | ✅ PASS |
| 2 | **Product** | `test_scenario_2_product_duplicate_sku_and_negative_price_rejected` | ✅ PASS |
| 3 | **Purchase** | `test_scenario_3_purchase_success_increments_stock` | ✅ PASS |
| 4 | **Sale** | `test_scenario_4_sale_success_decrements_stock` | ✅ PASS |
| 5 | **Insufficient Stock** | `test_scenario_5_insufficient_stock_rejected_without_data_change` | ✅ PASS |
| 6 | **Atomicity** | `test_scenario_6_atomicity_transaction_rollback_if_any_item_fails` | ✅ PASS |
| 7 | **Authorization** | `test_scenario_7_authorization_staff_cannot_access_admin_functions` | ✅ PASS |
| 8 | **Search** | `test_scenario_8_search_filter_and_pagination` | ✅ PASS |

---

## 10. Known Limitations (Batasan Sistem)

Sesuai dengan batasan ruang lingkup pada Slide 4 (*Project Brief Non-Scope*):
- **Sistem Pembayaran**: Tidak terintegrasi dengan Payment Gateway nyata (Midtrans/Xendit); transaksi kasir dan pesanan katalog menggunakan mekanisme pencatatan langsung (*direct checkout*).
- **Multi-Warehouse**: Sistem mengelola satu inventaris fisik pusat gudang sepatu (*central warehouse*), tanpa logistik antar-gudang multi-cabang kompleks.
- **Mata Uang**: Menggunakan mata uang tunggal Rupiah (IDR).
- **Akuntansi**: Fokus pada pencatatan barang masuk (*Stock-In*), barang keluar (*Stock-Out*), dan omzet kasir; tidak mencakup neraca buku besar atau penyusutan aset.

---

## 11. Panduan Code Ownership Interview (Tanya-Jawab Slide 24)

Untuk mempersiapkan sesi wawancara kepemilikan kode dengan dosen penguji, berikut ringkasan penjelasan teknis:

1. **Mengapa Sale memiliki relasi `hasMany` ke SaleItem?**  
   *Jawaban:* Dalam model data transaksi dagang (*header-detail pattern*), satu transaksi penjualan dapat terdiri dari banyak jenis sepatu dengan jumlah dan harga berbeda. Tabel `sales` menyimpan metadata transaksi umum (nomor nota, tanggal, kasir, total), sedangkan `sale_items` menyimpan rincian spesifik per produk.

2. **Di mana sistem memastikan stok tidak menjadi negatif?**  
   *Jawaban:* Validasi anti-minus dilakukan di sisi server sebelum pemotongan stok pada `SaleController::store()` dan `CatalogController::order()`. Kode memeriksa `if ($product->stock < $qty)`, dan jika kuantitas melebihi stok, sistem melempar `Exception` yang otomatis membatalkan seluruh transaksi dan menampilkan pesan error deskriptif.

3. **Mengapa total penjualan dihitung di server?**  
   *Jawaban:* Browser (*client-side*) berada di luar kendali server dan rentan terhadap manipulasi (misalnya melalui DevTools atau tools inspect network). Menghitung total di server dengan mengambil `selling_price` langsung dari database memastikan integritas finansial tidak dapat dipalsukan oleh pengguna.

4. **Apa risiko jika pengurangan stok dilakukan di luar `DB::transaction()`?**  
   *Jawaban:* Jika terjadi kegagalan (misalnya koneksi putus atau server mati setelah item pertama diproses), data akan berada dalam kondisi inkonsisten (*partial write*): stok terpotong namun nota penjualan gagal dibuat, atau nota tersimpan tanpa detail item. `DB::transaction()` menjamin sifat *Atomicity* (semua sukses atau semuanya batal).

5. **Bagaimana mencegah Staff mengakses fungsi Admin melalui URL langsung?**  
   *Jawaban:* Pencegahan dilakukan di tingkat rute dan kontrol server menggunakan middleware `admin` (`App\Http\Middleware\AdminMiddleware`), bukan hanya menyembunyikan tombol di Blade view. Jika user dengan peran `staff` mencoba mengakses rute seperti `/users` atau `/products/create`, server langsung menolak dengan status HTTP `403 Forbidden`.

6. **Apa yang terjadi jika dua penjualan memproses stok produk yang sama hampir bersamaan?**  
   *Jawaban:* Sistem menggunakan klausa `Product::lockForUpdate()->findOrFail(...)` di dalam transaksi database. Mekanisme *pessimistic locking* ini mengunci baris data di MySQL hingga transaksi pertama selesai (commit/rollback), sehingga transaksi kedua wajib menunggu dan membaca stok paling aktual, mencegah kondisi *race condition* dan *overselling*.

7. **Tunjukkan validasi SKU unik dan jelaskan peran constraint database.**  
   *Jawaban:* Validasi SKU dilakukan di Laravel via form request `'sku' => ['required', 'string', 'max:50', 'unique:products,sku']` pada `ProductController`. Namun, validasi aplikasi saja tidak cukup; integritas utama dilindungi oleh constraint `$table->string('sku', 50)->unique();` pada migrasi database MySQL untuk menjamin keunikan pada tingkat penyimpanan fisik.

8. **Ubah aturan minimum stock dan tunjukkan dampaknya.**  
   *Jawaban:* Batas minimum stok dikelola per produk pada kolom `minimum_stock` dan metode pembantu `isLowStock()` (`$this->stock <= $this->minimum_stock`). Ketika `minimum_stock` dinaikkan melebihi sisa stok saat ini, produk tersebut seketika diklasifikasikan sebagai *Low Stock* pada kartu metrik dasbor dan memicu badge peringatan kuning di inventaris.
