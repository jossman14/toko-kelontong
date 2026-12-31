# Toko Kelontong

Aplikasi kasir dan pencatatan stok untuk satu toko: penjualan, nota, utang pembeli, gudang, dan supplier. Dibuat dengan Laravel 13, Blade, dan MySQL/MariaDB. Tidak ada langkah build untuk CSS atau JavaScript.

## Memasang

Butuh PHP 8.3+, Composer, dan MySQL 8 atau MariaDB 10.6+.

```bash
composer install
cp .env.example .env        # isi DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate
php artisan toko:pengguna kasir@contoh.id --nama="Kasir"
php artisan serve
```

Tidak ada akun bawaan dan tidak ada halaman pendaftaran. Perintah `toko:pengguna` juga dipakai untuk mengganti kata sandi.

Di server: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true` (HTTPS), dan arahkan web server ke folder `public/`.

## Cara kerja

| Halaman | Guna |
|---|---|
| Kasir (`/penjualan/create`) | Pilih barang, isi uang diterima, simpan. Harga dan total dihitung di server, stok langsung berkurang |
| Nota (`/penjualan`) | Lihat, cetak, atau batalkan nota. Pembatalan mengembalikan stok serta membatalkan utang dan pembayarannya |
| Utang pembeli (`/hutang`) | Tercatat sendiri bila uang yang diterima kurang; pembelinya wajib dipilih |
| Pembayaran utang (`/piutang`) | Cicilan atas satu utang. Nama tabel lama `piutangs` dipertahankan |
| Gudang (`/gudang`) | Stok di gudang belum bisa dijual sebelum dipindahkan ke toko |
| Barang, Supplier, Pembeli | Data induk. Data yang dihapus tetap terbaca di nota lama |

Potongan harga ditulis dalam rupiah per barang, bukan persen.

## Naik dari versi lama (Laravel 5.8)

1. **Cadangkan basis data.**
2. Jalankan `php artisan migrate`. Semua kolom angka yang dulu teks diubah menjadi angka.
3. Bila ada harga atau jumlah yang tidak bisa dibaca, migrasi batal sebelum mengubah apa pun dan menyebut baris yang perlu diperbaiki.
4. Rujukan dan tanggal yang rusak, misalnya "Pilih Pembeli", dikosongkan dan nilai lamanya ditulis ke `storage/logs`.
5. Periksa kolom potongan: bila dulu diisi persen, ubah ke rupiah.

Stok lama tidak dihitung ulang, dan pembayaran lama tidak dikaitkan otomatis ke utangnya.

## Tes

Tes butuh basis data MySQL/MariaDB **kosong** bernama `toko_uji`; isinya dihapus setiap kali tes dijalankan.

```bash
DB_HOST=127.0.0.1 DB_USERNAME=root DB_PASSWORD= vendor/bin/phpunit
vendor/bin/pint --test
```
