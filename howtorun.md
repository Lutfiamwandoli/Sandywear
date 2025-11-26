Cara Menjalankan Project SandyWear

Berikut panduan lengkap menjalankan project Laravel SandyWear dari awal sampai bisa dijalankan di local environment.



1. Install Dependencies Laravel

Pastikan kamu sudah punya PHP dan Composer. Lalu jalankan:

'composer install'


Ini akan menginstall semua library yang dibutuhkan Laravel.



3. Generate Application Key

Laravel membutuhkan APP_KEY. Jalankan:

'php artisan key:generate'


Ini akan otomatis mengisi key di file .env.

4. Migrasi Database

Buat tabel-tabel database:



'php artisan migrate --seed'

5. Buat Storage Link

Agar file seperti gambar produk atau avatar user bisa diakses dari browser, jalankan:

'php artisan storage:link'


Ini akan membuat link public/storage → storage/app/public.

6. Install Frontend Dependencies

Pastikan sudah terinstall Node.js dan npm. Lalu jalankan:

'npm install'


Untuk compile CSS dan JS:

'npm run dev'

biarkan aja npm nya jalan, buka cmd baru terus jalankan laravel


7. Jalankan Server Laravel

Terakhir, jalankan server lokal:

'php artisan serve'


Buka browser, akses:

http://127.0.0.1:8000

8. Tips Tambahan

Jika ada error permission saat upload file, pastikan folder storage dan bootstrap/cache bisa ditulis:

chmod -R 775 storage bootstrap/cache


Pastikan database sudah dibuat di MySQL/PostgreSQL sebelum migrate.