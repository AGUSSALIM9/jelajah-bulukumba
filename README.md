# Jelajah Bulukumba - Laravel

Aplikasi promosi wisata Bulukumba berbasis Laravel. Website menampilkan
destinasi, pencarian, filter kategori, navigasi responsif, sejarah nama
Bulukumba, serta panduan berkunjung.

## Teknologi

- Laravel 13
- PHP 8.4.1 atau lebih baru
- Blade
- Eloquent ORM
- PostgreSQL (direkomendasikan) atau SQLite untuk pengembangan
- JavaScript untuk pencarian/filter dan menu seluler

## Persiapan

1. Pastikan PHP, Composer, dan PostgreSQL tersedia.
2. Salin `.env.example` menjadi `.env`.
3. Atur koneksi database PostgreSQL di `.env`.
4. Jalankan perintah berikut:

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

5. Buka `http://127.0.0.1:8000`.

Untuk pengujian lokal cepat, gunakan SQLite dengan mengatur
`DB_CONNECTION=sqlite` dan pastikan `database/database.sqlite` tersedia.

## Struktur Laravel

- `routes/web.php` - route halaman utama.
- `app/Http/Controllers/HomeController.php` - mengambil destinasi dari database.
- `app/Models/Category.php` - relasi kategori.
- `app/Models/Destination.php` - relasi destinasi.
- `resources/views/home.blade.php` - tampilan Blade utama.
- `public/css/styles.css` - gaya responsif.
- `public/js/script.js` - pencarian, filter, dan menu.
- `public/images/agus-salim.jpg` - foto identitas.
- `database/migrations` - struktur tabel Laravel.
- `database/seeders` - data awal enam destinasi.
- `database.sql` - alternatif skema PostgreSQL untuk pgAdmin/psql.
- `penjelasan-kode.md` - penjelasan lengkap kode Laravel.

## Database

Laravel memakai migration dan seeder:

```powershell
php artisan migrate:fresh --seed
```

Tabel utama:

- `categories` - kategori Pantai, Budaya, dan Alam.
- `destinations` - data destinasi, lokasi peta, foto, kredit, dan status publikasi.

Relasi: satu kategori memiliki banyak destinasi.

## Pengujian

```powershell
php artisan test
php artisan view:cache
php artisan route:list
```

## Link publik

Website statis hasil render Laravel dapat dibuka langsung:

- <https://agussalim9.github.io/jelajah-bulukumba/>

Workflow `.github/workflows/pages.yml` merender halaman Laravel dengan SQLite
dan menerbitkan snapshot HTML/CSS/JavaScript ke GitHub Pages. Snapshot ini
menyediakan tampilan dan interaksi publik, tetapi tidak menjalankan PHP atau
database langsung di GitHub Pages.
