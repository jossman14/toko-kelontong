# Audit keamanan (31 Desember 2026)

| Tingkat | Temuan | Status | Tes |
|---|---|---|---|
| Kritis | Tidak ada login sama sekali: siapa pun yang bisa membuka alamatnya dapat membaca, mengubah, dan menghapus data toko, pembeli, dan utang | Semua halaman butuh login; pendaftaran ditutup | `test_semua_halaman_butuh_login`, `test_perubahan_data_tanpa_login_ditolak` |
| Tinggi | Laravel 5.8 dan pustakanya sudah tidak dirawat dan punya celah yang diketahui | Laravel 13 | `composer audit` |
| Sedang | `create($request->all())` tanpa validasi: harga, total, dan jumlah apa pun diterima | Validasi di setiap isian; harga dan total dihitung server | `test_harga_dari_peramban_diabaikan`, `test_nota_rusak_ditolak` |
| Sedang | 16 MB halaman demo templat admin ikut dilayani di `public/template` | Dihapus | |
| Rendah | Skrip dari CDN dan tidak ada header keamanan | Semua aset lokal; CSP, `X-Frame-Options`, `nosniff` | `test_header_keamanan` |

Login dibatasi 5 percobaan per email dan alamat, serta 20 per alamat, tiap menit. Mengganti kata sandi mengakhiri sesi lain.

## Sisa risiko

- Semua akun punya hak yang sama; belum ada peran pemilik dan kasir.
- Pembatalan nota tidak mencatat siapa yang melakukannya.
- Di belakang proxy, atur `trustProxies` supaya pembatas login memakai alamat pengunjung yang benar.
