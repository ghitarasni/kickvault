# 📐 Kode Sumber Pembuatan Entity-Relationship Diagram (ERD)
### Proyek: KickVault - Footwear Distribution & Inventory Management System

Anda dapat menggunakan salah satu format di bawah ini pada situs pembuat diagram online gratis untuk menghasilkan diagram ERD visual secara otomatis dan mengunduhnya sebagai gambar (PNG / SVG / PDF).

---

## 0. Format UML / PlantUML (Untuk Draw.io / diagrams.net) ⭐ *(Khusus Draw.io)*

**Cara Menggunakan di draw.io**:
1. Buka [https://app.diagrams.net](https://app.diagrams.net) (atau aplikasi desktop draw.io).
2. Klik tombol **`+` (Insert)** di toolbar atas atau klik menu **Arrange** &rarr; **Insert** &rarr; **Advanced** &rarr; **PlantUML**.
3. Hapus teks contoh, lalu **Copy-Paste** seluruh kode PlantUML di bawah ini.
4. Klik tombol **Insert**. Draw.io akan langsung mengubah kode ini menjadi diagram ERD UML yang bisa digeser, diedit warna, dan di-export ke PNG/PDF!

```plantuml
@startuml
skinparam linetype ortho
skinparam roundcorner 5
skinparam shadowing false
skinparam classFontSize 12
skinparam classFontName "Segoe UI", Arial, sans-serif

entity "users" as users {
  * **id** : BIGINT <<PK>>
  --
  * name : VARCHAR(255)
  username : VARCHAR(255)
  * email : VARCHAR(255) <<UK>>
  * password : VARCHAR(255)
  * role : ENUM('admin','staff','customer')
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "categories" as categories {
  * **id** : BIGINT <<PK>>
  --
  * name : VARCHAR(100) <<UK>>
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "suppliers" as suppliers {
  * **id** : BIGINT <<PK>>
  --
  * name : VARCHAR(150)
  phone : VARCHAR(50)
  email : VARCHAR(150)
  contact_info : TEXT
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "products" as products {
  * **id** : BIGINT <<PK>>
  --
  * **category_id** : BIGINT <<FK>>
  * sku : VARCHAR(50) <<UK>>
  * name : VARCHAR(100)
  purchase_price : DECIMAL(12,2)
  selling_price : DECIMAL(12,2)
  price : DECIMAL(12,2)
  stock : INT
  minimum_stock : INT
  image_path : VARCHAR(255)
  deleted_at : TIMESTAMP <<SoftDelete>>
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "product_supplier" as product_supplier {
  * **id** : BIGINT <<PK>>
  --
  * **product_id** : BIGINT <<FK>>
  * **supplier_id** : BIGINT <<FK>>
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "purchases" as purchases {
  * **id** : BIGINT <<PK>>
  --
  * **supplier_id** : BIGINT <<FK>>
  * **user_id** : BIGINT <<FK>>
  * purchase_number : VARCHAR(50) <<UK>>
  total : DECIMAL(14,2)
  status : ENUM('completed','cancelled')
  purchased_at : TIMESTAMP
  notes : TEXT
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "purchase_items" as purchase_items {
  * **id** : BIGINT <<PK>>
  --
  * **purchase_id** : BIGINT <<FK>>
  * **product_id** : BIGINT <<FK>>
  * quantity : INT
  * unit_cost : DECIMAL(12,2)
  * subtotal : DECIMAL(14,2)
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "sales" as sales {
  * **id** : BIGINT <<PK>>
  --
  * **user_id** : BIGINT <<FK>>
  * sale_number : VARCHAR(50) <<UK>>
  total : DECIMAL(14,2)
  status : ENUM('completed','cancelled')
  sold_at : TIMESTAMP
  customer_name : VARCHAR(100)
  notes : TEXT
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "sale_items" as sale_items {
  * **id** : BIGINT <<PK>>
  --
  * **sale_id** : BIGINT <<FK>>
  * **product_id** : BIGINT <<FK>>
  * quantity : INT
  * unit_price : DECIMAL(12,2)
  * subtotal : DECIMAL(14,2)
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

entity "stock_movements" as stock_movements {
  * **id** : BIGINT <<PK>>
  --
  * **product_id** : BIGINT <<FK>>
  * **user_id** : BIGINT <<FK>>
  * type : ENUM('in','out')
  * quantity : INT
  notes : TEXT
  created_at : TIMESTAMP
  updated_at : TIMESTAMP
}

' Relasi Antar Tabel
categories ||--|{ products : "has (1:N)"
suppliers ||--o{ purchases : "supplies (1:N)"
users ||--o{ purchases : "creates (1:N)"
purchases ||--|{ purchase_items : "contains (1:N)"
products ||--o{ purchase_items : "included_in (1:N)"

users ||--o{ sales : "processes (1:N)"
sales ||--|{ sale_items : "contains (1:N)"
products ||--o{ sale_items : "included_in (1:N)"

products ||--o{ stock_movements : "tracks (1:N)"
users ||--o{ stock_movements : "records (1:N)"

products ||--o{ product_supplier : "has (M:N)"
suppliers ||--o{ product_supplier : "supplies (M:N)"

@enduml
```

---

## 1. Format DBML (Untuk dbdiagram.io) ⭐ *(Paling Direkomendasikan & Rapi)*

**Cara Menggunakan**:
1. Buka situs [https://dbdiagram.io/d](https://dbdiagram.io/d)
2. Hapus teks default di editor sebelah kiri, lalu **Copy-Paste** kode DBML di bawah ini.
3. Diagram visual otomatis terbentuk rapi di layar kanan.
4. Klik tombol **Export** di kanan atas untuk mengunduh gambar **PNG** atau **PDF**.

```dbml
// ==========================================
// KICKVAULT DATABASE SCHEMA (DBML)
// ==========================================

Table users {
  id bigint [pk, increment]
  name varchar(255) [not null]
  username varchar(255) [null]
  email varchar(255) [unique, not null]
  password varchar(255) [not null]
  role varchar(20) [not null, note: 'admin | staff | customer']
  created_at timestamp
  updated_at timestamp
}

Table categories {
  id bigint [pk, increment]
  name varchar(100) [unique, not null]
  created_at timestamp
  updated_at timestamp
}

Table suppliers {
  id bigint [pk, increment]
  name varchar(150) [not null]
  phone varchar(50) [null]
  email varchar(150) [null]
  contact_info text [null]
  created_at timestamp
  updated_at timestamp
}

Table products {
  id bigint [pk, increment]
  category_id bigint [not null, ref: > categories.id]
  sku varchar(50) [unique, not null]
  name varchar(100) [not null]
  purchase_price decimal(12,2) [default: 0]
  selling_price decimal(12,2) [default: 0]
  price decimal(12,2) [default: 0]
  stock int [default: 0]
  minimum_stock int [default: 5]
  image_path varchar(255) [null]
  deleted_at timestamp [null]
  created_at timestamp
  updated_at timestamp
}

Table product_supplier {
  id bigint [pk, increment]
  product_id bigint [not null, ref: > products.id]
  supplier_id bigint [not null, ref: > suppliers.id]
  created_at timestamp
  updated_at timestamp
}

Table purchases {
  id bigint [pk, increment]
  supplier_id bigint [not null, ref: > suppliers.id]
  user_id bigint [not null, ref: > users.id]
  purchase_number varchar(50) [unique, not null]
  total decimal(14,2) [default: 0]
  status varchar(20) [default: 'completed', note: 'completed | cancelled']
  purchased_at timestamp
  notes text [null]
  created_at timestamp
  updated_at timestamp
}

Table purchase_items {
  id bigint [pk, increment]
  purchase_id bigint [not null, ref: > purchases.id]
  product_id bigint [not null, ref: > products.id]
  quantity int [not null]
  unit_cost decimal(12,2) [not null]
  subtotal decimal(14,2) [not null]
  created_at timestamp
  updated_at timestamp
}

Table sales {
  id bigint [pk, increment]
  user_id bigint [not null, ref: > users.id]
  sale_number varchar(50) [unique, not null]
  total decimal(14,2) [default: 0]
  status varchar(20) [default: 'completed', note: 'completed | cancelled']
  sold_at timestamp
  customer_name varchar(100) [null]
  notes text [null]
  created_at timestamp
  updated_at timestamp
}

Table sale_items {
  id bigint [pk, increment]
  sale_id bigint [not null, ref: > sales.id]
  product_id bigint [not null, ref: > products.id]
  quantity int [not null]
  unit_price decimal(12,2) [not null]
  subtotal decimal(14,2) [not null]
  created_at timestamp
  updated_at timestamp
}

Table stock_movements {
  id bigint [pk, increment]
  product_id bigint [not null, ref: > products.id]
  user_id bigint [not null, ref: > users.id]
  type varchar(10) [not null, note: 'in | out']
  quantity int [not null]
  notes text [null]
  created_at timestamp
  updated_at timestamp
}
```

---

## 2. Format Mermaid (Untuk mermaid.live atau GitHub Markdown)

**Cara Menggunakan**:
1. Buka [https://mermaid.live](https://mermaid.live)
2. Masukkan kode di bawah pada panel sebelah kiri.
3. Anda bisa langsung download diagram sebagai PNG / SVG / copy clipboard.

```mermaid
erDiagram
    users ||--o{ purchases : "creates (1:N)"
    users ||--o{ sales : "processes (1:N)"
    users ||--o{ stock_movements : "records (1:N)"
    categories ||--o{ products : "categorizes (1:N)"
    suppliers ||--o{ purchases : "supplies (1:N)"
    suppliers ||--o{ product_supplier : "supplies (M:N)"
    products ||--o{ product_supplier : "supplied_by (M:N)"
    products ||--o{ purchase_items : "received_as (1:N)"
    products ||--o{ sale_items : "sold_as (1:N)"
    products ||--o{ stock_movements : "tracked_in (1:N)"
    purchases ||--|{ purchase_items : "contains (1:N)"
    sales ||--|{ sale_items : "contains (1:N)"

    users {
        bigint id PK
        string name
        string username
        string email UK
        string password
        string role "admin | staff | customer"
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string name UK
        timestamp created_at
        timestamp updated_at
    }

    suppliers {
        bigint id PK
        string name
        string phone
        string email
        text contact_info
        timestamp created_at
        timestamp updated_at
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
        timestamp deleted_at "SoftDelete"
        timestamp created_at
        timestamp updated_at
    }

    product_supplier {
        bigint id PK
        bigint product_id FK
        bigint supplier_id FK
        timestamp created_at
        timestamp updated_at
    }

    purchases {
        bigint id PK
        bigint supplier_id FK
        bigint user_id FK
        string purchase_number UK
        decimal total
        string status "completed | cancelled"
        timestamp purchased_at
        text notes
        timestamp created_at
        timestamp updated_at
    }

    purchase_items {
        bigint id PK
        bigint purchase_id FK
        bigint product_id FK
        int quantity
        decimal unit_cost
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    sales {
        bigint id PK
        bigint user_id FK
        string sale_number UK
        decimal total
        string status "completed | cancelled"
        timestamp sold_at
        string customer_name
        text notes
        timestamp created_at
        timestamp updated_at
    }

    sale_items {
        bigint id PK
        bigint sale_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    stock_movements {
        bigint id PK
        bigint product_id FK
        bigint user_id FK
        string type "in | out"
        int quantity
        text notes
        timestamp created_at
        timestamp updated_at
    }
```

---

## 3. Format SQL DDL (Untuk draw.io / diagrams.net)

**Cara Menggunakan di draw.io**:
1. Buka [https://app.diagrams.net](https://app.diagrams.net)
2. Klik menu **Arrange** &rarr; **Insert** &rarr; **Advanced** &rarr; **SQL**.
3. Tempelkan (*paste*) kode SQL di bawah ini, lalu klik **Insert**.
4. draw.io akan secara otomatis menata tabel dan garis relasi ERD.

```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255),
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'customer') NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE categories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE suppliers (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(150),
    contact_info TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE products (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    category_id BIGINT NOT NULL,
    sku VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    purchase_price DECIMAL(12,2) DEFAULT 0,
    selling_price DECIMAL(12,2) DEFAULT 0,
    price DECIMAL(12,2) DEFAULT 0,
    stock INT DEFAULT 0,
    minimum_stock INT DEFAULT 5,
    image_path VARCHAR(255),
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE product_supplier (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    product_id BIGINT NOT NULL,
    supplier_id BIGINT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

CREATE TABLE purchases (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    supplier_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    purchase_number VARCHAR(50) UNIQUE NOT NULL,
    total DECIMAL(14,2) DEFAULT 0,
    status ENUM('completed', 'cancelled') DEFAULT 'completed',
    purchased_at TIMESTAMP,
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE purchase_items (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    purchase_id BIGINT NOT NULL,
    product_id BIGINT NOT NULL,
    quantity INT NOT NULL,
    unit_cost DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(14,2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE sales (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    sale_number VARCHAR(50) UNIQUE NOT NULL,
    total DECIMAL(14,2) DEFAULT 0,
    status ENUM('completed', 'cancelled') DEFAULT 'completed',
    sold_at TIMESTAMP,
    customer_name VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE sale_items (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    sale_id BIGINT NOT NULL,
    product_id BIGINT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(14,2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE stock_movements (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    product_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    type ENUM('in', 'out') NOT NULL,
    quantity INT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```
