# PRD — Product Requirements Document

## Sistem Informasi Penjualan Mesh dan Clamp pada CV SBT

---

## 1. **Overview**

Aplikasi ini adalah platform Sistem Informasi Penjualan Mesh dan Clamp yang dirancang khusus untuk CV SBT (CV Shania Berkah Tehnik), sebuah perusahaan distributor alat teknik dan suku cadang untuk industri Pabrik Kelapa Sawit. Sistem ini mengintegrasikan proses pemesanan barang dari dua segmen pelanggan yang berbeda (individu dan perusahaan) serta manajemen administratif pesanan dalam satu platform terpadu berbasis web.

**Masalah yang diselesaikan:**
Selama ini, CV SBT masih mengandalkan proses pemesanan konvensional melalui WhatsApp dan email, yang menyebabkan:
- Proses pemrosesan transaksi lambat karena melibatkan entry data manual dan korespondensi terpisah
- Tidak ada pelacakan status pesanan real-time untuk pelanggan
- Pengarsipan dokumen tidak terorganisir dan sulit dilacak
- Beban kerja admin tinggi karena mengurus korespondensi manual berulang
- Risiko kesalahan data akibat duplikasi entry dan pemisahan sistem yang tidak tegas antara pelanggan individu dan perusahaan

**Tujuan Utama:**
Menyediakan platform digital terpadu yang mengotomatisasi seluruh proses pemesanan dari intake pertanyaan stok hingga pengarsipan transaksi, sehingga:
- Pelanggan individu dapat langsung memesan melalui katalog produk tanpa perlu menghubungi admin
- Pelanggan perusahaan dapat mengisi dan mengirim Purchase Order secara digital
- Admin mendapatkan dashboard untuk memverifikasi pembayaran dan mengelola status pesanan secara efisien
- Semua komunikasi dan dokumen tersimpan otomatis di satu database terpusat yang aman dan mudah dicari

---

## 2. **Requirements**

- **Sistem Multi-User:** Aplikasi dapat mengidentifikasi tipe pengguna (Customer Individu, Customer Perusahaan, atau Admin) dan menampilkan fitur yang sesuai dengan peran mereka.
- **Katalog Produk:** Menampilkan daftar lengkap produk yang dijual (Wire Mesh, V-Clamp Ring, dan lainnya) dengan detail harga dan stok.
- **Sistem Keranjang Belanja:** Pelanggan individu dapat menambah/mengurangi barang sebelum checkout.
- **Template Surat Pemesanan:** Pelanggan perusahaan dapat mengakses template Purchase Order dalam format digital, mengisi data, dan mengirimkannya melalui sistem.
- **Manajemen Pesanan Admin:** Admin dapat melihat daftar pesanan masuk, melakukan validasi stok, dan mengubah status pesanan (Pending → Verified → Processing → Shipped → Completed).
- **Verifikasi Pembayaran:** Admin dapat mencatat dan memverifikasi pembayaran dari pelanggan (manual transfer bank atau bukti pembayaran).
- **Pelacakan Status Real-Time:** Pelanggan dapat melihat status pesanan mereka kapan saja melalui dashboard pelanggan.
- **Sistem Notifikasi:** Pelanggan menerima notifikasi otomatis melalui email ketika status pesanan diperbarui.
- **Pengarsipan Digital:** Semua dokumen, Purchase Order, dan riwayat komunikasi tersimpan otomatis dalam satu database untuk kemudahan audit dan penelusuran.
- **Antarmuka Mobile-Friendly:** Sistem harus dioptimalkan untuk diakses di perangkat mobile mengingat mayoritas pengguna Indonesia menggunakan smartphone.

---

## 3. **Core Features**

### **A. Fitur untuk Customer Individu**
- **Telusuri Katalog Produk:** Melihat daftar semua produk dengan foto, deskripsi, harga, dan ketersediaan stok real-time.
- **Cek Ketersediaan Stok:** Fitur pencarian untuk mengetahui apakah produk tersedia atau tidak.
- **Kelola Keranjang Belanja:** Menambah/mengurangi jumlah barang, melihat total harga, dan melakukan checkout dalam hitungan menit.
- **Finalisasi Pesanan:** Mengisi data diri (nama, nomor WA, alamat), memilih metode pembayaran, dan mengirimkan pesanan.
- **Pelacakan Pesanan:** Melihat status pesanan mereka (Submitted → Verified → Ready to Ship → Shipped).
- **Riwayat Pembelian:** Mengakses arsip semua pesanan sebelumnya beserta invoice dan bukti pembayaran.

### **B. Fitur untuk Customer Perusahaan**
- **Akses Template Purchase Order:** Mengunduh atau mengisi template surat pemesanan digital.
- **Edit Dokumen PO Digital:** Melengkapi data perusahaan, nama produk, jumlah, alamat pengiriman, dan catatan khusus.
- **Kirim PO via Sistem:** Mengirimkan dokumen PO langsung melalui aplikasi (bukan email manual), sehingga terekam otomatis dalam sistem.
- **Verifikasi PO:** Menerima konfirmasi bahwa PO telah diterima dan diproses.
- **Pelacakan Pesanan Korporat:** Melihat status pesanan dengan detail lebih lengkap (validasi item, konfirmasi pembayaran, tanggal estimasi pengiriman).
- **Manajemen Perubahan Pesanan:** Mengajukan revisi atau pembatalan pesanan melalui aplikasi.

### **C. Fitur untuk Admin**
- **Dashboard Admin:** Panel kontrol untuk melihat ringkasan pesanan masuk hari ini, pesanan yang menunggu verifikasi, dan pesanan yang sudah dikirim.
- **Manajemen Pesanan:** Melihat daftar semua pesanan dalam satu tempat, dengan filter berdasarkan status, tanggal, atau tipe pelanggan.
- **Validasi & Verifikasi:** Mengecek item pesanan, memvalidasi stok tersedia, dan mengkonfirmasi pesanan valid.
- **Verifikasi Pembayaran:** Mencatat bukti pembayaran (transfer bank, screenshot mutasi rekening) dan menandai pembayaran sebagai verified.
- **Update Status Pesanan:** Mengubah status pesanan (Pending → Verified → Processing → Ready to Ship → Shipped → Completed) dan sistem otomatis mengirim notifikasi ke pelanggan.
- **Manajemen Stok (Opsional):** Admin dapat mengupdate data stok barang ketika ada perubahan (barang baru masuk, barang terjual).
- **Laporan & Export:** Export laporan penjualan harian/bulanan dalam format Excel, melihat analisa penjualan per produk.
- **Manajemen Akun Pelanggan:** Melihat profil pelanggan, mengaktifkan/menonaktifkan akun, dan mengelola batasan akses jika diperlukan.

---

## 4. **User Flow**

### **A. Alur Customer Individu**
1. **Browsing & Pencarian:** Customer membuka aplikasi dan melihat katalog produk atau mencari produk spesifik menggunakan fitur search.
2. **Cek Stok:** Customer melihat ketersediaan stok secara real-time di halaman produk.
3. **Keranjang Belanja:** Customer menambahkan barang yang diinginkan ke keranjang, dapat mengubah jumlah atau menghapus item.
4. **Checkout:** Customer menekan tombol "Finalisasi Pesanan", mengisi data diri (nama lengkap, nomor WA, alamat pengiriman), dan memilih metode pembayaran.
5. **Konfirmasi Pesanan:** Sistem menampilkan ringkasan pesanan (daftar item, total harga, instruksi pembayaran), dan pelanggan dapat mengirimkan pesanan dengan menekan tombol "Kirim Pesanan".
6. **Invoice & Notifikasi:** Pelanggan menerima email berisi invoice, nomor referensi pesanan, dan instruksi pembayaran.
7. **Melakukan Pembayaran:** Pelanggan mentransfer uang ke rekening yang tertera dalam invoice.
8. **Pelacakan Status:** Pelanggan dapat melihat status pesanan mereka di dashboard ("Menunggu Verifikasi Pembayaran" → "Dibayar/Dikonfirmasi" → "Diproses" → "Siap Dikirim" → "Dikirim" → "Selesai").
9. **Notifikasi Perubahan Status:** Setiap kali status berubah, pelanggan menerima email notifikasi.

### **B. Alur Customer Perusahaan**
1. **Login ke Aplikasi:** Customer memasukkan email dan password, sistem mengenali tipe akun sebagai "Perusahaan".
2. **Akses Template PO:** Customer memilih menu "Template Surat Pemesanan" atau "Purchase Order".
3. **Edit Dokumen:** Customer mengisi detail pesanan dalam template yang telah disediakan (nama barang, jumlah, spesifikasi, alamat pengiriman, PIC/Contact Person).
4. **Pratinjau & Validasi:** Customer dapat melihat pratinjau dokumen sebelum mengirimkan.
5. **Kirim PO:** Customer menekan tombol "Kirim Purchase Order", dokumen otomatis tersimpan dalam sistem dan admin mendapatkan notifikasi.
6. **Konfirmasi Penerimaan:** Admin mengkonfirmasi penerimaan PO, pelanggan menerima email konfirmasi dengan nomor referensi.
7. **Verifikasi Pembayaran:** Pelanggan diminta untuk mentransfer dana sesuai total pesanan. Admin memverifikasi pembayaran dalam waktu 1-2 hari kerja.
8. **Pelacakan Pesanan Korporat:** Customer dapat melihat status pesanan dengan detail yang lebih lengkap, termasuk tanggal estimasi pengiriman dan PIC yang menangani.
9. **Manajemen Perubahan:** Jika ada kebutuhan perubahan atau pembatalan, customer dapat mengajukannya melalui formulir perubahan pesanan di dalam aplikasi.

### **C. Alur Admin**
1. **Login Dashboard Admin:** Admin memasukkan email dan password untuk masuk ke panel admin.
2. **Melihat Notifikasi Pesanan Masuk:** Dashboard menampilkan notifikasi pesanan baru dari individu atau perusahaan.
3. **Membuka Daftar Pesanan:** Admin dapat melihat semua pesanan dalam bentuk tabel/list dengan filter berdasarkan status, tipe pelanggan, atau tanggal.
4. **Validasi Pesanan:** Admin membuka detail setiap pesanan, mengecek item dan stok, memvalidasi bahwa pesanan dapat dipenuhi.
5. **Menunggu Pembayaran:** Admin menandai status pesanan sebagai "Menunggu Pembayaran/Verifikasi".
6. **Menerima Bukti Pembayaran:** Pelanggan mengirimkan bukti transfer (screenshot mutasi rekening atau photo). Admin dapat melihat notifikasi.
7. **Verifikasi Pembayaran:** Admin mengecek apakah nominal pembayaran sesuai dengan total pesanan, kemudian menandai sebagai "Pembayaran Terverifikasi".
8. **Update Status:** Admin mengubah status menjadi "Diproses" (barang sedang disiapkan), kemudian "Siap Dikirim" ketika barang sudah disiapkan.
9. **Pengiriman:** Admin mengubah status menjadi "Dikirim" dan dapat menambahkan nomor resi pengiriman. Pelanggan otomatis menerima email dengan nomor resi.
10. **Konfirmasi Selesai:** Setelah barang diterima pelanggan, admin mengubah status menjadi "Selesai".
11. **Laporan:** Admin dapat melihat ringkasan penjualan harian/bulanan, menganalisa produk terlaris, dan export laporan untuk kebutuhan akuntansi.

---

## 5. **Architecture**

Sistem dikembangkan menggunakan arsitektur **Monolithic Web Application** dengan struktur sebagai berikut:

```
┌─────────────────────────────────────────────────┐
│           Client Layer (Frontend)               │
│  - Web Browser (Chrome, Firefox, Safari)        │
│  - Mobile Responsive UI (Bootstrap/Tailwind)    │
└──────────────────┬──────────────────────────────┘
                   │ (HTTP/HTTPS Request)
┌──────────────────▼──────────────────────────────┐
│        Application Layer (Backend)              │
│  - Framework: CodeIgniter 4 / PHP 8.1          │
│  - Routing & Controllers                        │
│  - Business Logic & Data Processing             │
└──────────────────┬──────────────────────────────┘
                   │ (SQL Query)
┌──────────────────▼──────────────────────────────┐
│        Database Layer (Data Storage)            │
│  - Database: MySQL 8.0 / MariaDB 10.5          │
│  - Tables: Users, Products, Orders, Payments   │
│  - Indexes untuk performa optimal                │
└─────────────────────────────────────────────────┘
```

**Alur Teknis Sistem:**

```mermaid
sequenceDiagram
    actor Customer
    participant Frontend
    participant Backend API
    participant Database
    actor Admin
    
    Customer->>Frontend: Akses Katalog Produk
    Frontend->>Backend API: GET /products
    Backend API->>Database: SELECT * FROM products
    Database-->>Backend API: Data Produk
    Backend API-->>Frontend: JSON Response
    Frontend-->>Customer: Tampilkan Katalog
    
    Customer->>Frontend: Pilih Barang & Checkout
    Frontend->>Backend API: POST /orders/create
    Backend API->>Database: INSERT INTO orders
    Database-->>Backend API: Order ID Created
    Backend API-->>Frontend: Return Invoice
    Frontend-->>Customer: Tampilkan Invoice
    
    Customer->>Frontend: Upload Bukti Pembayaran
    Frontend->>Backend API: POST /payments/verify
    Backend API->>Database: UPDATE orders SET status='verified'
    Database-->>Backend API: Success
    Backend API-->>Frontend: Payment Confirmed
    
    Admin->>Frontend: Login Dashboard
    Frontend->>Backend API: GET /admin/orders
    Backend API->>Database: SELECT * FROM orders
    Database-->>Backend API: Daftar Order
    Backend API-->>Frontend: JSON Response
    Frontend-->>Admin: Tampilkan Dashboard
    
    Admin->>Frontend: Update Status Order
    Frontend->>Backend API: PATCH /orders/{id}/status
    Backend API->>Database: UPDATE orders SET status='processing'
    Database-->>Backend API: Success
    Backend API-->>Frontend: Status Updated
    Backend API-->>Customer: Send Email Notification
```

---

## 6. **Database Schema**

### **Entity Relationship Diagram (ERD)**

```
USERS (Pengguna Sistem)
    ├── CUSTOMERS (Pelanggan)
    │   ├── INDIVIDUAL_CUSTOMERS (Pelanggan Individu)
    │   └── CORPORATE_CUSTOMERS (Pelanggan Perusahaan)
    └── ADMINS (Admin/Staff)

PRODUCTS (Katalog Produk)
    ├── INVENTORY (Stok Barang)
    └── PRODUCT_PRICES (Harga)

ORDERS (Pesanan)
    ├── ORDER_ITEMS (Detail Item Per Pesanan)
    ├── PAYMENTS (Pembayaran)
    ├── ORDER_STATUS_LOGS (Riwayat Perubahan Status)
    └── PURCHASE_ORDERS (Dokumen PO untuk Perusahaan)

COMMUNICATIONS (Komunikasi)
    ├── NOTIFICATIONS (Notifikasi Email/SMS)
    └── ACTIVITY_LOGS (Riwayat Aktivitas)
```

### **Daftar Tabel dan Kolom**

**1. `users` — Akun Pengguna**
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20),
    user_type ENUM('individual', 'corporate', 'admin') NOT NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**2. `individual_customers` — Profil Pelanggan Individu**
```sql
CREATE TABLE individual_customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    address TEXT NOT NULL,
    city VARCHAR(50),
    postal_code VARCHAR(10),
    company_name VARCHAR(100) NULL,
    company_address TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

**3. `corporate_customers` — Profil Pelanggan Perusahaan**
```sql
CREATE TABLE corporate_customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    company_name VARCHAR(100) NOT NULL,
    company_address TEXT NOT NULL,
    city VARCHAR(50),
    postal_code VARCHAR(10),
    pic_name VARCHAR(100) NOT NULL,
    pic_phone VARCHAR(20),
    pic_email VARCHAR(100),
    tax_id VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

**4. `products` — Katalog Produk**
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_code VARCHAR(50) UNIQUE NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    unit_price INT NOT NULL,
    stock_quantity INT DEFAULT 0,
    min_order_quantity INT DEFAULT 1,
    image_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**5. `orders` — Pesanan**
```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    customer_type ENUM('individual', 'corporate') NOT NULL,
    total_amount INT NOT NULL,
    status ENUM('pending', 'verified', 'processing', 'ready_to_ship', 'shipped', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id)
);
```

**6. `order_items` — Detail Item Pesanan**
```sql
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

**7. `payments` — Pembayaran**
```sql
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL UNIQUE,
    payment_method ENUM('bank_transfer', 'credit_card', 'cash') DEFAULT 'bank_transfer',
    amount_paid INT NOT NULL,
    payment_proof_url VARCHAR(255),
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    verified_by INT,
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (verified_by) REFERENCES users(id)
);
```

**8. `purchase_orders` — Dokumen PO (untuk Perusahaan)**
```sql
CREATE TABLE purchase_orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL UNIQUE,
    po_number VARCHAR(50),
    po_document_url VARCHAR(255),
    submitted_at TIMESTAMP,
    status ENUM('draft', 'submitted', 'received', 'rejected') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);
```

**9. `order_status_logs` — Riwayat Perubahan Status**
```sql
CREATE TABLE order_status_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    changed_by INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (changed_by) REFERENCES users(id)
);
```

**10. `notifications` — Notifikasi Email**
```sql
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipient_id INT NOT NULL,
    order_id INT,
    notification_type ENUM('order_created', 'payment_verified', 'status_updated', 'order_shipped', 'order_completed'),
    email_subject VARCHAR(255),
    email_body TEXT,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recipient_id) REFERENCES users(id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);
```

---

## 7. **Tech Stack**

- **Framework Web (Backend):** **CodeIgniter 4** — PHP framework modern dengan dokumentasi lengkap, routing yang elegan, dan middleware security bawaan. Cocok untuk MVP dengan timeline cepat.
- **Database:** **MySQL 8.0 / MariaDB 10.5** — Database relasional terpercaya, performa tinggi, dan mudah di-backup untuk keperluan compliance dan audit.
- **Frontend Templating:** **Bootstrap 5** + **HTML5/CSS3** — Responsive design untuk mobile-friendly, menggunakan template DeskApp yang sudah ada sebagai base.
- **Frontend JavaScript:** **jQuery** + **Vanilla JS** — Untuk interaksi dinamis (form validation, real-time search, cart management).
- **Authentication & Session:** **CodeIgniter Session Library** + **Password Hashing (bcrypt)** — Secure login dan session management.
- **Email Service:** **PHP Mail / SMTP (Mailer Library)** — Untuk mengirim notifikasi invoice, status update, dan konfirmasi pesanan secara otomatis.
- **File Upload:** **CodeIgniter Upload Library** — Untuk upload bukti pembayaran, dokumen PO, dan file lainnya.
- **Deployment:** **Linux Web Server (Apache/Nginx)** dengan **PHP 8.1+** — Deployment di shared hosting atau VPS lokal Indonesia untuk kecepatan akses.

---

## 8. **Security & Compliance**

- **Password Hashing:** Menggunakan bcrypt untuk penyimpanan password yang aman.
- **SQL Injection Prevention:** Menggunakan prepared statements (parameterized queries) di seluruh database interaction.
- **CSRF Protection:** Token CSRF di setiap form submission.
- **Input Validation & Sanitization:** Validasi input di client-side dan server-side.
- **Role-Based Access Control (RBAC):** Pembatasan akses berdasarkan user role (individual, corporate, admin).
- **HTTPS Encryption:** Semua komunikasi antara client dan server menggunakan HTTPS/TLS.
- **Audit Logging:** Riwayat semua aktivitas admin (perubahan status, verifikasi pembayaran) dicatat dalam activity log untuk compliance.
- **Data Backup:** Database di-backup secara berkala untuk disaster recovery.

---

## 9. **Testing & Quality Assurance**

- **Unit Testing:** Testing individual functions/methods menggunakan PHPUnit.
- **Integration Testing:** Testing alur end-to-end (dari customer login hingga pesanan selesai).
- **Black Box Testing:** Testing dari perspektif user tanpa mengetahui internal code, melibatkan pemilik CV SBT dan sample users.
- **Performance Testing:** Load testing untuk memastikan sistem dapat handle traffic normal harian.
- **Security Testing:** Penetration testing dasar untuk mengidentifikasi vulnerability.

---

## 10. **Future Enhancements (Phase 2)**

- **Payment Gateway Integration:** Integrasi dengan Midtrans, iPaymu, atau payment gateway lokal untuk pembayaran online real-time.
- **Inventory Management:** Sistem manajemen stok otomatis yang terintegrasi dengan sistem pemesanan.
- **Mobile App:** Native mobile app untuk iOS dan Android.
- **Reporting & Analytics:** Dashboard analytics yang lebih komprehensif dengan visualisasi data (charts, graphs).
- **Multi-Warehouse Support:** Jika CV SBT membuka cabang baru.
- **API Integration:** Membuka API publik untuk integrasi dengan sistem pihak ketiga (e-commerce, ERP).
- **Subscription Model:** Fitur subscription otomatis untuk pelanggan korporat dengan pemesanan rutin.

---

## 11. **Success Metrics**

- **Kecepatan Pemrosesan:** Rata-rata waktu dari pesanan masuk hingga verifikasi pembayaran kurang dari 2 jam.
- **Akurasi Data:** 99.9% - tidak ada missing order atau duplikasi data.
- **User Adoption:** Minimal 80% pelanggan aktif menggunakan aplikasi dalam bulan pertama setelah launch.
- **Kepuasan Pengguna:** NPS (Net Promoter Score) minimal 70 dari survey pengguna.
- **Uptime:** 99.5% system uptime di luar maintenance window.
- **Cost Reduction:** Pengurangan 50% waktu kerja admin yang sebelumnya dihabiskan untuk korespondensi manual.

---

**Document Version:** 1.0  
**Last Updated:** 2026  
**Author:** Tim Development  
**Status:** APPROVED
