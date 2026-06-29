# Dokumentasi Aplikasi InvenToko

**Sistem Manajemen Inventaris dan Penjualan UMKM**

Versi: 1.0.0

---

## 1. Gambaran Umum

InvenToko adalah aplikasi web berbasis PHP untuk membantu pelaku UMKM mengelola
data produk, stok masuk/keluar, transaksi penjualan, dan laporan. Aplikasi ini
ditujukan untuk satu pengguna admin (kasir/pemilik toko) dan dirancang untuk
dijalankan di lingkungan lokal seperti Laragon atau XAMPP.

### Fitur Utama
- **Autentikasi**: login/logout admin dengan password ter-hash (bcrypt).
- **Dashboard**: ringkasan statistik (total produk, penjualan & pendapatan hari ini, stok rendah, transaksi terakhir).
- **Manajemen Produk**: tambah, ubah, hapus, cari, dan filter produk.
- **Stok Masuk**: mencatat penambahan stok dari supplier/restok.
- **Stok Keluar**: mencatat pengurangan stok (rusak, kadaluarsa, retur).
- **Penjualan**: membuat transaksi multi-item dengan invoice otomatis dan pengurangan stok otomatis.
- **Detail & Cetak Invoice**: melihat rincian transaksi dan mencetaknya.
- **Laporan**: rekap penjualan per periode + produk terlaris.

---

## 2. Teknologi yang Digunakan

| Komponen | Teknologi |
|----------|-----------|
| Bahasa server | PHP (native, tanpa framework) |
| Akses database | ekstensi `mysqli` (prosedural) |
| Database | MySQL / MariaDB |
| UI Framework | Bootstrap 5.3.3 (via CDN) |
| Ikon | Bootstrap Icons 1.11.3 |
| Font | Google Fonts - Inter |
| Notifikasi | SweetAlert2 |
| Lingkungan target | Laragon (Apache + MySQL) |

---

## 3. Struktur Folder

```
bila cantik/
├── .htaccess                  # Proteksi file sensitif & halaman error
├── index.php                  # Entry point (redirect login/dashboard)
│
├── assets/
│   ├── css/style.css          # Stylesheet kustom (tema, layout, komponen)
│   ├── img/logo.svg           # Logo aplikasi
│   └── js/script.js           # Skrip front-end (sidebar, konfirmasi, dll.)
│
├── config/
│   ├── app.php                # Konstanta aplikasi & fungsi helper
│   └── database.php           # Koneksi MySQL
│
├── includes/
│   ├── auth_check.php         # Pengaman halaman (wajib login)
│   ├── header.php             # Navbar + pembuka HTML
│   ├── sidebar.php            # Menu navigasi samping
│   └── footer.php             # Penutup HTML + flash message
│
├── modules/                   # Logika pemrosesan (controller)
│   ├── auth/
│   │   ├── login_process.php
│   │   └── logout_process.php
│   ├── products/
│   │   ├── create.php
│   │   ├── update.php
│   │   └── delete.php
│   ├── sales/
│   │   └── create_sale.php
│   └── stock/
│       ├── stock_in_process.php
│       └── stock_out_process.php
│
├── pages/                     # Halaman tampilan (view)
│   ├── login.php
│   ├── dashboard.php
│   ├── products.php
│   ├── product_form.php
│   ├── stock_in.php
│   ├── stock_out.php
│   ├── sales.php
│   ├── sale_detail.php
│   └── reports.php
│
└── sql/
    ├── db_inventaris_umkm.sql # Skema + data awal (dummy)
    └── setup_admin.php        # Script sekali pakai untuk set password admin
```

Pola arsitektur: **pages** (view) menampilkan data dan form, lalu form dikirim ke
**modules** (controller) untuk diproses, kemudian dialihkan kembali ke pages
dengan flash message hasilnya.

---

## 4. Struktur Database

Nama database: `db_inventaris_umkm` (charset `utf8mb4`).

### Tabel `users`
Menyimpan data admin/pengguna.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | ID pengguna |
| name | VARCHAR(100) | Nama lengkap |
| username | VARCHAR(50) UNIQUE | Username login |
| password | VARCHAR(255) | Hash password (bcrypt) |
| created_at | TIMESTAMP | Waktu dibuat |

### Tabel `products`
Data master produk.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | ID produk |
| name | VARCHAR(150) | Nama produk |
| category | VARCHAR(100) | Kategori |
| buy_price | DECIMAL(12,2) | Harga beli |
| sell_price | DECIMAL(12,2) | Harga jual |
| stock | INT | Jumlah stok saat ini |
| unit | VARCHAR(30) | Satuan (pcs, kg, dll.) |
| description | TEXT | Deskripsi (opsional) |
| created_at / updated_at | TIMESTAMP | Audit waktu |

### Tabel `stock_in`
Riwayat barang masuk. FK `product_id` → `products(id)` `ON DELETE CASCADE`.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | ID |
| product_id | INT FK | Produk |
| quantity | INT | Jumlah masuk |
| date | DATE | Tanggal |
| note | VARCHAR(255) | Keterangan |
| created_at | TIMESTAMP | Waktu dicatat |

### Tabel `stock_out`
Riwayat barang keluar (non-penjualan). Struktur identik dengan `stock_in`.

### Tabel `sales` (header transaksi)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | ID transaksi |
| invoice_number | VARCHAR(50) UNIQUE | Nomor invoice (INV-YYYYMMDD-XXX) |
| date | DATETIME | Tanggal & waktu transaksi |
| total_amount | DECIMAL(15,2) | Total nilai transaksi |
| customer_name | VARCHAR(100) | Nama pelanggan (default 'Umum') |
| note | VARCHAR(255) | Catatan |
| created_at | TIMESTAMP | Waktu dicatat |

### Tabel `sale_details` (item transaksi)
FK `sale_id` → `sales(id)`, `product_id` → `products(id)`, keduanya `ON DELETE CASCADE`.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AI PK | ID |
| sale_id | INT FK | Transaksi induk |
| product_id | INT FK | Produk |
| quantity | INT | Jumlah |
| price | DECIMAL(12,2) | Harga satuan saat dijual |
| subtotal | DECIMAL(15,2) | quantity × price |

### Relasi Antar Tabel
```
users (mandiri, untuk login)

products 1 ──< stock_in
products 1 ──< stock_out
products 1 ──< sale_details >── 1 sales
```

---

## 5. Penjelasan File

### 5.1 Konfigurasi

**`config/app.php`** — Pusat konfigurasi aplikasi. Mendefinisikan konstanta
`APP_NAME`, `APP_FULL_NAME`, `APP_VERSION`, `BASE_URL`, set zona waktu
`Asia/Jakarta`, memulai session, dan menyediakan fungsi helper:
- `formatRupiah($angka)` — format angka jadi "Rp 1.000".
- `formatTanggal($tanggal)` — format tanggal ke Bahasa Indonesia (mis. "5 Juni 2026").
- `formatTanggalWaktu($tanggal)` — tanggal + jam.
- `generateInvoice($conn)` — buat nomor invoice unik harian (INV-YYYYMMDD-XXX).
- `setFlash($type, $message)` / `getFlash()` — pesan notifikasi sekali tampil.

**`config/database.php`** — Membuat koneksi `mysqli` ke `localhost` dengan user
`root` tanpa password (default Laragon), database `db_inventaris_umkm`, charset
`utf8mb4`. Menghentikan eksekusi jika koneksi gagal.

### 5.2 Includes (komponen bersama)

**`includes/auth_check.php`** — Disertakan di setiap halaman terproteksi. Jika
`$_SESSION['user_id']` tidak ada, pengguna dialihkan ke halaman login.

**`includes/header.php`** — Membuka dokumen HTML, memuat CSS/JS dari CDN dan
stylesheet kustom, menampilkan navbar atas berisi brand, tanggal, dan dropdown
user dengan tombol logout.

**`includes/sidebar.php`** — Menu navigasi samping. Menyorot menu aktif
berdasarkan nama file halaman (`$current_page`). Berisi tautan ke Dashboard,
Produk, Stok Masuk, Stok Keluar, Penjualan, dan Laporan.

**`includes/footer.php`** — Menutup HTML, memuat Bootstrap JS, SweetAlert2, dan
`script.js`. Jika ada flash message, ditampilkan otomatis sebagai popup
SweetAlert2.

### 5.3 Entry Point

**`index.php`** — Titik masuk aplikasi. Jika sudah login → `dashboard.php`,
jika belum → `login.php`.

### 5.4 Modul Autentikasi

**`modules/auth/login_process.php`** — Memproses form login. Mengambil username
& password, mencari user dengan **prepared statement** (aman dari SQL injection),
memverifikasi password dengan `password_verify()`. Jika cocok, membuat session
dan mengarahkan ke dashboard; jika gagal, kembali ke login dengan pesan error.

**`modules/auth/logout_process.php`** — Mengosongkan session, menghapus cookie
session, menghancurkan session, lalu mengarahkan ke halaman login.

### 5.5 Modul Produk

**`modules/products/create.php`** — Validasi input (nama & kategori wajib, harga
& stok tidak negatif), cek duplikasi nama, lalu INSERT dengan prepared statement.

**`modules/products/update.php`** — Mirip create, tetapi UPDATE berdasarkan `id`.
Stok tidak diubah di sini (diubah lewat menu stok). Cek duplikasi nama kecuali
untuk produk itu sendiri.

**`modules/products/delete.php`** — Menghapus produk berdasarkan `id` (via GET).
Karena foreign key `ON DELETE CASCADE`, data terkait di `stock_in`, `stock_out`,
dan `sale_details` ikut terhapus.

### 5.6 Modul Stok

**`modules/stock/stock_in_process.php`** — Validasi produk & jumlah, lalu dalam
satu **transaksi database**: INSERT ke `stock_in` dan menambah `products.stock`.
Commit jika sukses, rollback jika gagal.

**`modules/stock/stock_out_process.php`** — Sama seperti stok masuk, tetapi
mengurangi stok. Ada validasi tambahan: jumlah keluar tidak boleh melebihi stok
tersedia.

### 5.7 Modul Penjualan

**`modules/sales/create_sale.php`** — Inti transaksi penjualan. Dalam satu
transaksi database:
1. INSERT header ke `sales` (dengan nomor invoice dari `generateInvoice`).
2. Untuk tiap item: cek ketersediaan stok, INSERT ke `sale_details`, kurangi stok produk.
3. Hitung ulang total dari subtotal (lebih akurat) dan update `sales.total_amount`.

Jika ada item yang stoknya kurang, seluruh transaksi di-`rollback` (gagal total),
menjaga konsistensi data.

### 5.8 Halaman (View)

**`pages/login.php`** — Halaman login mandiri (tanpa header/sidebar). Menampilkan
form username/password dan pesan error login.

**`pages/dashboard.php`** — Menampilkan kartu statistik, pendapatan bulan ini,
daftar produk stok rendah, dan transaksi terakhir.

**`pages/products.php`** — Tabel daftar produk dengan pencarian dan filter
kategori. Tiap baris punya tombol edit dan hapus (hapus dikonfirmasi via
SweetAlert2). Badge stok berwarna sesuai jumlah (habis/rendah/aman).

**`pages/product_form.php`** — Form tambah/edit produk. Mode ditentukan oleh ada
tidaknya parameter `id`. Saat edit, field stok dikunci (read-only). Form dikirim
ke `create.php` atau `update.php` sesuai mode.

**`pages/stock_in.php`** — Form catat stok masuk + tabel riwayat stok masuk.

**`pages/stock_out.php`** — Form catat stok keluar + tabel riwayat. Ada skrip JS
yang menampilkan info stok tersedia saat produk dipilih dan membatasi input.

**`pages/sales.php`** — Daftar riwayat transaksi + modal "Transaksi Baru".
Pembuatan transaksi dikelola JavaScript di sisi klien (menambah/menghapus item,
validasi stok, hitung total real-time) sebelum dikirim ke `create_sale.php`.

**`pages/sale_detail.php`** — Tampilan invoice satu transaksi beserta item-itemnya,
dengan tombol cetak (memanfaatkan `window.print()` dan kelas `no-print`).

**`pages/reports.php`** — Laporan penjualan berdasarkan rentang tanggal. Berisi
ringkasan statistik (jumlah transaksi, total/rata-rata/maksimum pendapatan),
tabel transaksi dengan grand total, dan daftar 5 produk terlaris.

### 5.9 SQL & Setup

**`sql/db_inventaris_umkm.sql`** — Script pembuatan database, 6 tabel, dan data
awal: 1 admin, 10 produk dummy, beberapa data stok masuk, dan 3 transaksi contoh.

**`sql/setup_admin.php`** — Dijalankan sekali untuk menge-set ulang password admin
menjadi `admin123` (ter-hash dengan `password_hash`). **Sebaiknya dihapus setelah
dipakai.**

### 5.10 Lainnya

**`.htaccess`** — Menolak akses langsung ke file `.sql`, `.md`, `.txt`, `.log`,
dan mengarahkan error 404/403 ke halaman login. (Hanya berlaku di Apache.)

---

## 6. Alur Kerja Aplikasi

### Alur Login
```
index.php → login.php → (submit) → login_process.php
   → cek user (prepared statement) → password_verify()
   → set session → dashboard.php
```

### Alur Transaksi Penjualan
```
sales.php (modal, pilih item via JS)
   → create_sale.php
       BEGIN TRANSACTION
         insert sales (header)
         untuk tiap item: cek stok → insert sale_details → kurangi stok
         update total_amount
       COMMIT / ROLLBACK
   → kembali ke sales.php (flash message)
```

### Alur Stok
```
stock_in.php / stock_out.php
   → stock_in_process.php / stock_out_process.php
       BEGIN TRANSACTION
         insert riwayat → update products.stock (+/-)
       COMMIT / ROLLBACK
```

---

## 7. Cara Menjalankan

### Menggunakan Laragon (disarankan)
1. Letakkan folder proyek di `C:\laragon\www\bila cantik`.
2. Jalankan Laragon, klik **Start All** (Apache + MySQL).
3. Impor database: buka phpMyAdmin → import `sql/db_inventaris_umkm.sql`,
   atau jalankan script SQL tersebut.
4. (Opsional) Buka `http://localhost/bila cantik/sql/setup_admin.php`
   untuk memastikan password admin benar, lalu hapus file itu.
5. Akses `http://localhost/bila cantik/`.

### Menggunakan Server Bawaan PHP
```bash
php -S 127.0.0.1:8000 -t "<folder-induk-proyek>"
```
Lalu buka `http://127.0.0.1:8000/bila%20cantik/index.php`. Pastikan MySQL aktif
dan database sudah diimpor.

### Kredensial Default
- **Username**: `admin`
- **Password**: `admin123`

---

## 8. Catatan Keamanan

Aplikasi ini dibuat untuk keperluan pembelajaran. Beberapa hal yang sebaiknya
diperhatikan jika ingin dipakai di lingkungan nyata:

- **SQL injection**: sebagian query sudah memakai prepared statement (login,
  insert/update produk, insert transaksi). Namun banyak query lain masih
  menyisipkan variabel langsung ke string SQL (mis. `delete.php`, sebagian
  query di `sales.php`, `reports.php`, `dashboard.php`). Variabel tersebut sudah
  di-`intval()`/`mysqli_real_escape_string()` di kebanyakan tempat, tetapi
  sebaiknya seluruhnya dipindahkan ke prepared statement agar konsisten.
- **Kontrol akses**: hanya ada satu peran (admin) dan pengecekan login sederhana.
  Tidak ada proteksi CSRF pada form.
- **File setup**: `sql/setup_admin.php` harus dihapus setelah dipakai karena bisa
  mereset password admin.
- **Konfigurasi DB**: kredensial database (`root` tanpa password) hanya cocok untuk
  lokal; ganti untuk produksi.
- **`.htaccess`** hanya efektif di Apache, tidak pada server bawaan PHP atau Nginx.
