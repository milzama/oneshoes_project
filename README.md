# OneShoesOneClean

Starter website sistem informasi pelayanan laundry sepatu berbasis Laravel MVC untuk UMKM, dengan role `admin` dan `pelanggan`.

## Stack

- Backend: Laravel MVC
- Database: MySQL
- Auth: Laravel Breeze Blade
- Frontend: Blade, Tailwind CSS CDN, Alpine.js, AOS, Chart.js, Lucide icons
- Fitur UI: landing page modern, SaaS dashboard, modal CRUD, toast notification, loading skeleton, dark mode, tracking stepper, timeline status

## Struktur Folder

```text
OneShoesOneClean/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── CustomerController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   └── ServiceController.php
│   │   │   ├── Customer/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   └── ProfileController.php
│   │   │   ├── Controller.php
│   │   │   └── LandingController.php
│   │   └── Middleware/
│   │       └── EnsureRole.php
│   └── Models/
│       ├── Order.php
│       ├── Payment.php
│       ├── Service.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_04_28_000100_create_services_table.php
│   │   ├── 2026_04_28_000200_create_orders_table.php
│   │   └── 2026_04_28_000300_create_payments_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── admin/
│       ├── components/
│       ├── customer/
│       ├── layouts/
│       └── welcome.blade.php
└── routes/
    └── web.php
```

## Relasi Database

- `User hasMany Order`
- `Service hasMany Order`
- `Order belongsTo User`
- `Order belongsTo Service`
- `Order hasOne Payment`

Status pesanan:

- `pending`
- `diterima`
- `cuci`
- `pengeringan`
- `selesai`

Status pembayaran:

- `pending`
- `paid`

## Akun Seeder

```text
Admin
Email    : admin@oneshoesoneclean.test
Password : password

Pelanggan contoh
Email    : milzama@example.test
Password : password
```

## Cara Menjalankan

Folder ini berisi file custom aplikasi. Cara paling aman adalah memasangnya di project Laravel fresh yang sudah punya Breeze.

1. Buat project Laravel.

```bash
composer create-project laravel/laravel OneShoesOneCleanApp
cd OneShoesOneCleanApp
```

2. Install Breeze Blade untuk register, login, logout, session, CSRF, dan basic auth.

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

3. Salin isi folder `OneShoesOneClean` ini ke root project Laravel fresh, lalu replace file yang sama.

4. Atur koneksi MySQL di `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=oneshoesoneclean
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migration dan seeder.

```bash
php artisan migrate:fresh --seed
php artisan serve
```

6. Buka aplikasi.

```text
http://127.0.0.1:8000
```

## Fitur yang Sudah Ada

- Landing page modern dengan hero, visual produk, animasi AOS, CTA login/register
- Register dan login dari Laravel Breeze
- Role middleware untuk `admin` dan `pelanggan`
- Admin dashboard dengan statistik, pendapatan, pesanan aktif, pelanggan, pending payment
- Chart.js untuk tren bulanan dan komposisi status
- CRUD pelanggan
- CRUD layanan
- CRUD pesanan
- Update status pesanan
- Verifikasi pembayaran
- Laporan dengan filter tanggal/bulan/tahun, print, dan export CSV
- Pelanggan dapat melihat layanan, membuat pesanan, checkout QRIS simulasi, tracking status, riwayat, dan edit profil
- Pelanggan dapat menentukan jumlah pasang sepatu, menulis deskripsi sepatu, dan mengupload foto bukti pada setiap pemesanan
- Pelanggan dapat memilih metode penyerahan: `Pick up` ke rumah pelanggan atau `Drop point` di Mawish Coffee
- Admin wajib mengunggah foto sepatu sebelum dicuci dan sesudah dicuci saat mengubah status pesanan menjadi `Selesai`
- Progress bar visual stepper
- Timeline animasi tracking pesanan
- Toast notification
- Modal popup CRUD
- Search, filter, pagination
- Validasi backend dan validasi dasar frontend
- Responsive mobile-first
- Dark mode

## Catatan Implementasi

- File login/register tidak ditulis ulang karena disediakan oleh Laravel Breeze.
- Pembayaran QRIS saat ini simulasi. Untuk Midtrans sandbox, ganti method `pay()` pada `app/Http/Controllers/Customer/OrderController.php` dengan request Snap API, lalu simpan `transaction_id` dari Midtrans.
- Foto pesanan disimpan langsung ke `public/uploads/orders/shoes` agar mudah dibuka di project lokal Windows tanpa `storage:link`.
- Foto hasil pengerjaan admin disimpan langsung ke `public/uploads/orders/completion` dan ditampilkan pada tracking pelanggan.
- Drop point tetap saat ini adalah Mawish Coffee, Jl. K.H. Wahid Hasyim No.2A, Kranggan, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50138.
- Tracking status menggunakan polling JSON ringan di route `customer.orders.status`. Untuk real-time penuh, bisa ditingkatkan memakai Laravel Reverb/Pusher.
