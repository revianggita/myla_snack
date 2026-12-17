README.txt
Nama Sistem : Website e-CRM Myla Snack

Deskripsi :
Website penjualan Myla Snack dengan fitur katalog produk, kategori, keranjang, checkout, pembayaran, pengaduan pelanggan, pengelolaan pengaduan oleh admin, voucher pelanggan, dan notifikasi pelanggan.

Teknologi dan kebutuhan :
- PHP >= 8.1
- Laravel 10
- Composer
- MySQL
- Node.js dan NPM (untuk kompilasi aset frontend bila diperlukan)
- Web server lokal, misalnya Laragon

Instalasi :
1. Ekstrak source code atau clone repository:
   git clone https://github.com/revianggita/myla_snack.git
2. Masuk ke folder proyek:
   cd myla-snack
3. Instal dependensi PHP:
   composer install
4. Salin .env.example menjadi .env:
   copy .env.example .env
5. Buat database MySQL, lalu sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD pada .env.
6. Buat application key:
   php artisan key:generate
7. Jalankan migrasi:
   php artisan migrate
8. Jika aset frontend perlu dibangun:
   npm install
   npm run build
9. Jalankan aplikasi:
   php artisan serve
10. Buka alamat yang ditampilkan Artisan (umumnya http://127.0.0.1:8000).

Akun Demo :
Belum ditemukan akun demo yang dibuat melalui seeder. DatabaseSeeder masih kosong. Buat akun admin dan pelanggan melalui fitur registrasi/penyiapan database, lalu pastikan role admin/customer diatur sesuai mekanisme autentikasi aplikasi sebelum demo. Jangan mencantumkan username/password yang belum diuji.

Repository :
https://github.com/revianggita/myla_snack

Catatan :
- Konfigurasi .env tidak disertakan dalam dokumentasi karena berisi konfigurasi lokal/rahasia.
- Source code memiliki migration dan model testimoni, tetapi fitur testimoni belum selesai (controller kosong dan route/view tidak ditemukan).
- Halaman profil/riwayat pelanggan juga belum ditemukan.
- Lakukan pengujian seluruh fitur di localhost sebelum mengisi hasil aktual pada tabel black box.