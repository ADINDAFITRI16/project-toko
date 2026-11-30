# Proyek Aplikasi Toko

## Deskripsi
Proyek ini merupakan aplikasi toko berbasis Laravel 13 menggunakan starter kit Svelte, Inertia.js, dan database SQLite.

## Teknologi
- Laravel 13.43.0
- PHP 8.4.27
- Svelte
- Inertia.js
- SQLite
- Tailwind CSS

## Fitur Halaman Tentang
Halaman Tentang Aplikasi menampilkan:
- Nama aplikasi dari `config('app.name')`.
- Versi Laravel dari `app()->version()`.
- Tiga informasi fitur aplikasi toko.

## Route
| Method | URL | Nama Route | Controller |
|---|---|---|---|
| GET | /tentang | about | AboutController |

## Alur Request /tentang

Urutan proses ketika pengguna mengakses halaman Tentang Aplikasi:

1. **public/index.php**  
   Menjadi titik awal masuknya request HTTP ke aplikasi Laravel.

2. **vendor/autoload.php**  
   Memuat class dan dependency yang dibutuhkan aplikasi.

3. **bootstrap/app.php**  
   Menginisialisasi aplikasi Laravel.

4. **Laravel HTTP Kernel**  
   Memproses request melalui middleware yang sesuai.

5. **routes/web.php**  
   Mencocokkan URL `/tentang` dengan route GET bernama `about` dan mengarahkannya ke `AboutController`.

6. **app/Http/Controllers/AboutController.php**  
   Menjalankan method `__invoke()` dan menyiapkan data `appName`, `laravelVersion`, dan `features`.

7. **Inertia.js**  
   Mengirimkan data halaman ke frontend melalui mekanisme Inertia.

8. **resources/js/app.ts**  
   Menentukan komponen halaman yang akan ditampilkan berdasarkan nama komponen dari Inertia.

9. **resources/js/pages/About.svelte**  
   Menerima props menggunakan `$props()` dan menampilkan informasi Tentang Aplikasi kepada pengguna.

## Database
Database yang digunakan adalah SQLite.

## Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite:

```bash
npm.cmd run dev
```

Akses aplikasi:

http://localhost:8000/

Halaman Tentang:

http://localhost:8000/tentang

Login :
- username : admin@toko.com
- Password : Admin12345

## Bukti Pengujian
Dokumentasi pengujian Network:

1. Screenshot kunjungan pertama dengan respons HTML.
2. Screenshot navigasi Inertia melalui Link dengan respons JSON dan header `X-Inertia: true`.
