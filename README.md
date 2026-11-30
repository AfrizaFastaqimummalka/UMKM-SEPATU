# ShoeMaster

Aplikasi web untuk membantu operasional toko sepatu, mulai dari pengelolaan produk dan stok hingga pencatatan transaksi.

## Fitur

- Dashboard ringkasan penjualan dan stok.
- Pengelolaan kategori, produk, dan pemasok.
- Kasir (POS), pembayaran, dan cetak struk.
- Riwayat dan detail transaksi.
- Login dan manajemen akun.

## Teknologi

- Laravel 12, Livewire 3, dan Laravel Jetstream
- SQLite sebagai database bawaan
- Tailwind CSS dan Vite

## Menjalankan aplikasi

Pastikan PHP 8.2 atau lebih baru, Composer, dan Node.js/npm sudah terpasang.

```powershell
git clone https://github.com/AfrizaFastaqimummalka/UMKM-SEPATU.git
cd UMKM-SEPATU
composer install
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu masuk menggunakan akun demo:

- Email: `admin@shoemaster.com`
- Password: `password`

Akun tersebut hanya untuk pengembangan lokal. Ganti kata sandi atau hapus akun demo sebelum aplikasi digunakan di lingkungan produksi.
