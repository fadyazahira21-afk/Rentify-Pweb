# Rentify — Sistem Penyewaan Barang

Project UAS Pemrograman Web, Kelompok 6.
Program Studi Teknologi Informasi, Fakultas Sains dan Teknologi, UIN Ar-Raniry Banda Aceh.

Rentify adalah aplikasi web penyewaan barang berbasis **Laravel 12** dan **MySQL**. Pengunjung dapat melihat katalog, customer dapat mengajukan sewa beberapa barang sekaligus, membayarnya, lalu mengajukan pengembalian, dan admin memproses pengajuan: memverifikasi pembayaran, menyetujui atau menolak, mengecek dan mengonfirmasi pengembalian beserta denda. Setelah barang kembali, customer dapat memberi ulasan.

## Anggota Kelompok 6

| No | Nama | NIM |
|----|------|-----|
| 1 | Fadya Zahira | 240705002 |
| 2 | Cut Ismaton Nufus | 240705025 |
| 3 | Salsabila | 240705037 |
| 4 | Maqfirah Mz | 240705165 |

## Fitur

- **Katalog barang** dengan pencarian dan filter kategori, serta detail barang beserta rating dan ulasan.
- **Autentikasi manual** (register, login, logout) dengan dua role: `customer` dan `admin`. Admin mewakili toko, sehingga tidak bisa menyewa.
- **Sewa multi-barang**: satu pengajuan dapat berisi beberapa barang, biaya dihitung otomatis (tarif × jumlah × hari sewa).
- **Pembayaran** (simulasi): customer mengirim pembayaran, admin memverifikasi. Sewa hanya dapat disetujui setelah pembayaran terverifikasi.
- **Manajemen stok**: stok berkurang saat sewa disetujui dan bertambah saat barang dikembalikan (`DB::transaction`).
- **Pengembalian dan denda**: denda keterlambatan Rp25.000 per hari dan denda kerusakan yang diisi admin.
- **Pengajuan pengembalian**: customer memberi tahu bahwa barang dikembalikan. Status menjadi *Menunggu pengecekan* sampai admin mengecek barang dan mengonfirmasi.
- **Info toko**: alamat, jam buka, WhatsApp, tujuan pembayaran, dan aturan sewa (diatur di `config/toko.php`).
- **Ulasan**: rating 1–5 dan komentar, hanya dari pemilik sewa yang sudah dikembalikan.
- **Dashboard** dan **kelola kategori, barang, dan sewa** untuk admin.

## Teknologi

- PHP 8.2+, Laravel 12
- MySQL
- Blade dan Tailwind CSS (melalui CDN)

## Rancangan Database

| Tabel | Fungsi |
|-------|--------|
| `users` | Data pengguna (admin dan customer) |
| `categories` | Kategori barang |
| `products` | Data barang |
| `bookings` | Transaksi penyewaan |
| `booking_details` | Detail barang yang disewa (tabel pivot) |
| `payments` | Pembayaran |
| `returns` | Pengembalian |
| `penalties` | Denda |
| `reviews` | Ulasan pelanggan |

## Status Sewa

| Status | Arti | Pengaruh ke stok |
|--------|------|------------------|
| `menunggu` | Diajukan customer, belum diproses | Belum berubah |
| `disewa` | Disetujui admin, barang dipinjam | Berkurang |
| `dikembalikan` | Barang kembali, denda dicatat | Bertambah |
| `ditolak` | Pengajuan ditolak admin | Tidak berubah |

Label *Menunggu pengecekan* bukan status baru. Sewanya masih `disewa`, dengan kolom `return_requested_at` yang sudah terisi.

## Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MySQL (misalnya melalui XAMPP)
- Git
- Koneksi internet (Tailwind, font, dan gambar contoh dimuat dari internet)

## Cara Instalasi

1. Clone repository dan masuk ke foldernya:

   ```bash
   git clone https://github.com/fadyazahira21-afk/Rentify-Pweb.git
   cd Rentify-Pweb
   ```

2. Pasang dependensi PHP:

   ```bash
   composer install
   ```

3. Salin file environment lalu buat application key:

   ```bash
   copy .env.example .env      # Windows (Command Prompt)
   # Copy-Item .env.example .env   # Windows (PowerShell)
   # cp .env.example .env          # Linux / macOS

   php artisan key:generate
   ```

4. Jalankan MySQL, lalu buat database kosong bernama `rentify_db` (misalnya lewat phpMyAdmin di `http://localhost/phpmyadmin`).

5. Buka file `.env` dan atur koneksi database. Laravel 12 secara bawaan memakai SQLite, jadi ubah `DB_CONNECTION` menjadi `mysql`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rentify_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Buat tabel dan isi data contoh:

   ```bash
   php artisan migrate --seed
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser. Biarkan terminal tetap terbuka selama aplikasi dipakai.

### Memperbarui instalasi lama

Kalau project sudah pernah dipasang, jalankan ini setelah mengambil kode terbaru:

```bash
git pull origin main
php artisan migrate
```

## Akun Demo

Dibuat otomatis oleh seeder:

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@rentify.test` | `password123` |
| Customer | `customer@rentify.test` | `password123` |

Akun ini hanya untuk keperluan demo dan praktikum. Pendaftar baru dari halaman Daftar selalu menjadi `customer`; akun admin hanya dibuat lewat seeder.

## Alur Penggunaan Singkat

1. Customer login, membuka katalog, lalu memilih barang dan mengisi tanggal serta jumlah.
2. Customer mengirim pembayaran pada halaman detail sewa.
3. Admin memverifikasi pembayaran, lalu menyetujui sewa (stok berkurang).
4. Customer membawa barang ke toko, lalu menekan **Ajukan Pengembalian** pada halaman detail sewa.
5. Admin mengecek barang, mengisi kondisi dan denda kerusakan (jika ada), lalu menekan **Konfirmasi Dikembalikan** (stok pulih, denda dihitung). Admin tetap bisa mengonfirmasi walaupun customer belum mengajukan.
6. Customer dapat memberi ulasan untuk setiap barang.

## Struktur Singkat

```
app/Http/Controllers/   AuthController, CatalogController, CategoryController,
                        ProductController, BookingController, PaymentController,
                        ReviewController, ManageBookingController, dll.
app/Models/             User, Category, Product, Booking, Payment,
                        BookingReturn, Penalty, Review
config/toko.php         Info toko dan tujuan pembayaran
database/migrations/    Migration tabel dan perubahannya
database/seeders/       Akun demo, kategori, dan barang contoh
resources/views/        Layout, katalog, sewa, dan halaman admin (Blade)
routes/web.php          Seluruh route aplikasi
```

## Catatan

- Gambar barang contoh diambil dari Unsplash dan Bing, sehingga membutuhkan internet. Admin dapat mengganti URL gambar lewat menu **Barang**.
- Model untuk tabel `returns` bernama `BookingReturn`, karena `Return` adalah kata yang dicadangkan PHP.
- Info toko dan rekening di `config/toko.php` masih data dummy. Ganti sebelum dipakai publik.
- Denda keterlambatan dihitung dari tanggal admin mengonfirmasi pengembalian.
- Menjalankan ulang `php artisan db:seed` mengembalikan stok, tarif, dan gambar barang contoh ke nilai awal.