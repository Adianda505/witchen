# Witchen - Aplikasi E-Commerce UMKM

Witchen adalah aplikasi toko online (e-commerce) untuk produk UMKM, khususnya makanan, camilan, kue, dan roti. Aplikasi ini dibangun dengan Laravel dan menyediakan dua peran pengguna, yaitu **Admin** dan **Pelanggan**.

Pelanggan dapat melihat produk, mencari produk, menambahkan ke keranjang, melakukan checkout, membayar melalui Midtrans, memantau pesanan, mengajukan pengembalian barang (return), serta berkomunikasi dengan admin melalui fitur chat. Admin dapat mengelola produk, kategori, stok, pesanan, pelanggan, pengajuan return, dan melihat laporan dalam bentuk PDF.

## Fitur

### Pelanggan

- Registrasi dan login (email/password atau akun Google)
- Halaman beranda dengan katalog dan carousel produk
- Pencarian dan detail produk
- Keranjang belanja
- Checkout dari keranjang maupun "Beli Sekarang"
- Pengelolaan alamat pengiriman (tambah, ubah, hapus, alamat utama)
- Pembayaran melalui Midtrans (QRIS, transfer, e-wallet, COD)
- Riwayat dan detail pesanan
- Pembatalan pesanan sebelum diproses admin
- Konfirmasi pesanan diterima
- Pengajuan return/reklamasi dengan bukti foto (maksimal 1x24 jam setelah pesanan diterima)
- Konfirmasi penerimaan produk pengganti
- Cetak struk/bukti pembayaran (PDF)
- Chat dengan admin
- Notifikasi status pesanan dan return
- Pengaturan profil

### Admin

- Dashboard dengan statistik penjualan, pesanan, produk, pelanggan, dan return
- Data dashboard realtime
- Laporan dashboard dalam format PDF
- CRUD produk dan kategori
- Pengelolaan stok
- Pengelolaan pesanan dan perubahan status pesanan
- Daftar pelanggan beserta ekspor PDF
- Verifikasi pengajuan return (setujui ganti produk / pengembalian dana / tolak)
- Laporan pesanan, produk, kategori, stok, pelanggan, dan return dalam format PDF
- Chat dengan pelanggan
- Notifikasi pesanan baru

## Teknologi

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Database:** MySQL (default pengembangan), SQLite (pengujian)
- **Autentikasi:** Laravel Breeze, Laravel Socialite (Google)
- **Pembayaran:** Midtrans
- **PDF:** barryvdh/laravel-dompdf
- **Hak Akses:** middleware role (admin/pelanggan), spatie/laravel-permission
- **Pengujian:** Pest / PHPUnit

## Kebutuhan Sistem

- PHP >= 8.3
- Composer
- Node.js dan NPM
- MySQL (atau database lain yang didukung Laravel)
- Akun Midtrans (Sandbox untuk pengembangan)
- Google OAuth Client (untuk login dengan Google)

## Instalasi

1. Clone repository lalu masuk ke direktori proyek.

   ```bash
   git clone <url-repository> witchen_project
   cd witchen_project
   ```

2. Install dependensi PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

3. Salin berkas environment dan generate application key.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi database pada `.env`.

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=witchen
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Buat database (misal `witchen`), lalu jalankan migrasi dan seeder.

   ```bash
   php artisan migrate --seed
   ```

6. Buat symbolic link untuk penyimpanan file (gambar produk dan bukti return).

   ```bash
   php artisan storage:link
   ```

7. Build aset frontend.

   ```bash
   npm run build
   ```

8. Jalankan aplikasi.

   ```bash
   php artisan serve
   ```

   Atau jalankan seluruh layanan pengembangan sekaligus (server, queue, log, dan Vite):

   ```bash
   composer run dev
   ```

## Konfigurasi Environment

Selain konfigurasi database, beberapa variabel berikut perlu diisi agar fitur berjalan penuh.

### Login Google

Buat OAuth Client ID di Google Cloud Console, lalu isi:

```env
GOGGLE_CLIENT_ID=
GOGGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Redirect URI di Google Console harus sama dengan `GOOGLE_REDIRECT_URI`.

### Midtrans

```env
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Untuk pengembangan lokal, daftarkan URL webhook Midtrans ke endpoint:

```text
http://<domain-anda>/midtrans/notification
```

Gunakan alat seperti ngrok agar Midtrans dapat mengakses server lokal.

### Queue dan Email

Notifikasi diproses melalui queue. Untuk pengembangan, pastikan queue berjalan:

```bash
php artisan queue:listen --tries=1 --timeout=0
```

Konfigurasi email dapat disesuaikan pada variabel `MAIL_*` di `.env`.

## Akun Default

Seeder membuat satu akun admin:

| Role  | Email                  | Password   |
| ----- | ---------------------- | ---------- |
| Admin | adminWitchen@gmail.com | admin123   |

Segera ubah kredensial ini untuk lingkungan produksi.

Akun pelanggan dapat dibuat melalui halaman registrasi atau login dengan Google.

## Pengujian

Jalankan seluruh pengujian:

```bash
composer test
```

atau

```bash
php artisan test
```

## Struktur Direktori

```text
app/
├── Http/
│   ├── Controllers/       # Controller admin, pelanggan, auth, checkout, order, return, chat
│   ├── Middleware/        # RoleMiddleware (admin/pelanggan)
│   └── Requests/          # Form request validasi
├── Models/                # Product, Category, Cart, Transaction, ProductReturn, Chat, dll.
├── Notifications/         # Notifikasi pesanan dan return
└── View/                  # Komponen layout
database/
├── migrations/            # Skema database
└── seeders/               # Data awal (user, kategori, produk, transaksi)
resources/
├── css/                   # Tailwind CSS
├── js/                    # Alpine.js, theme, search
└── views/                 # Blade: admin, pelanggan, auth, profile, orders, dll.
routes/
├── web.php                # Routing utama
└── auth.php               # Routing autentikasi
tests/
├── Feature/               # Pengujian fitur
└── Unit/                  # Pengujian unit
```

## Alur Singkat Aplikasi

1. Pelanggan mendaftar/login, lalu memilih produk dari beranda.
2. Produk ditambahkan ke keranjang atau langsung dibeli.
3. Pelanggan memilih alamat pengiriman dan metode pembayaran, lalu checkout.
4. Pembayaran diproses melalui Midtrans; status pembayaran diperbarui melalui webhook.
5. Admin memproses pesanan dan memperbarui status pengiriman.
6. Pelanggan mengonfirmasi pesanan diterima dan dapat mengajukan return dalam 1x24 jam.
7. Admin memutuskan return: ganti produk atau pengembalian dana.

## Lisensi

Proyek ini dibuat untuk keperluan Kerja Praktek. Framework Laravel bersifat open-source dan dilisensikan di bawah [MIT license](https://opensource.org/licenses/MIT).
