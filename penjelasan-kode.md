# Penjelasan Kode Laravel Jelajah Bulukumba

Dokumen ini menjelaskan struktur dan alur aplikasi **Jelajah Bulukumba**
setelah dikonversi menjadi Laravel 13.

## 1. Arsitektur aplikasi

Laravel menggunakan pola MVC:

- **Model** mengakses tabel database.
- **View** menampilkan HTML melalui Blade.
- **Controller** mengambil data dan mengirimnya ke view.
- **Route** menghubungkan URL dengan controller.

Alur halaman utama:

```text
Browser -> routes/web.php -> HomeController -> Destination/Category
-> database -> resources/views/home.blade.php -> browser
```

## 2. Route

File `routes/web.php` berisi:

```php
Route::get('/', HomeController::class)->name('home');
```

Saat pengguna membuka `/`, Laravel menjalankan `HomeController` dan memberi nama
route `home`.

## 3. Controller

`app/Http/Controllers/HomeController.php` menjalankan query:

```php
Destination::query()
    ->with('category')
    ->where('is_published', true)
    ->orderBy('display_order')
    ->get();
```

Fungsi:

- mengambil hanya destinasi yang dipublikasikan;
- memuat relasi kategori sekaligus;
- mengurutkan berdasarkan `display_order`;
- mengirim hasil ke view `home`.

## 4. Model dan relasi

### Category

`app/Models/Category.php` menyimpan kategori. Model memiliki relasi:

```php
public function destinations(): HasMany
{
    return $this->hasMany(Destination::class);
}
```

Artinya satu kategori dapat memiliki banyak destinasi.

### Destination

`app/Models/Destination.php` memiliki relasi:

```php
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
```

Artinya setiap destinasi hanya memiliki satu kategori.

Model juga mengubah `display_order` menjadi integer dan `is_published` menjadi
boolean.

## 5. Database dan migration

Migration membuat tabel `categories` dan `destinations`.

Tabel `categories` menyimpan:

- `name`
- `slug`
- `description`
- `sort_order`
- `created_at`, `updated_at`

Tabel `destinations` menyimpan:

- `category_id`
- `name`, `slug`
- `summary`, `location`, `map_url`
- `image_url`, `image_alt`
- `image_credit`, `image_credit_url`, `image_license`
- `image_status`
- `display_order`
- `is_published`
- `created_at`, `updated_at`

`category_id` adalah foreign key. `restrictOnDelete()` mencegah kategori
dihapus selama masih dipakai destinasi.

## 6. Seeder

`database/seeders/DestinationSeeder.php` mengisi:

- tiga kategori: Pantai, Budaya, Alam;
- enam destinasi: Tanjung Bira, Tebing Apparalang, Wisata Donggia,
  Pantai Bara, Ammatoa Kajang, dan Kapal Phinisi.

`updateOrCreate()` memperbarui data yang sudah ada dan mencegah duplikasi
berdasarkan `slug`.

Donggia memiliki `image_status = missing` dan `image_url = null`; website
menampilkan gambar ilustrasi lokal/pengganti tanpa menyatakan foto asli
Donggia.

## 7. View Blade

`resources/views/home.blade.php` menggabungkan HTML dengan Blade.

Contoh perulangan:

```blade
@foreach ($destinations as $destination)
    <article data-category="{{ $destination->category->slug }}">
        {{ $destination->name }}
    </article>
@endforeach
```

Blade:

- `{{ ... }}` menampilkan nilai dengan escaping untuk mencegah XSS;
- `@foreach` mengulang daftar destinasi;
- `@if` menampilkan kredit foto hanya bila tersedia;
- `asset(...)` membuat URL aset dari folder `public`.

View menampilkan foto brand melalui:

```blade
{{ asset('images/agus-salim.jpg') }}
```

## 8. Aset publik

Folder `public` berisi aset yang dapat diakses browser:

- `public/css/styles.css`
- `public/js/script.js`
- `public/images/agus-salim.jpg`

CSS mengatur tampilan responsif. JavaScript tetap mengelola:

- pencarian destinasi;
- filter kategori;
- jumlah hasil;
- pesan hasil kosong;
- menu navigasi seluler.

JavaScript membaca atribut `data-category` dan `data-search` pada kartu yang
dibuat Blade.

## 9. Pencarian dan filter

`public/js/script.js`:

1. mengambil semua tombol filter dan kartu destinasi;
2. menyimpan kategori aktif;
3. mengubah kata kunci menjadi huruf kecil;
4. memeriksa kategori;
5. memeriksa teks pencarian;
6. menampilkan kartu hanya jika kedua syarat cocok;
7. memperbarui jumlah hasil atau pesan kosong.

Jika kategori `semua`, semua kategori diterima. Jika kata kunci kosong,
pencarian tidak membatasi hasil.

## 10. PostgreSQL

Untuk PostgreSQL, `.env.example` memakai:

```text
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=jelajah_bulukumba
DB_USERNAME=postgres
DB_PASSWORD=
```

Untuk menjalankan:

```powershell
php artisan migrate --seed
```

`database.sql` adalah alternatif untuk membuat struktur/data langsung melalui
pgAdmin atau `psql`. Laravel sebaiknya memakai migration dan seeder agar
struktur aplikasi tercatat dengan baik.

## 11. Menjalankan aplikasi

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## 12. Pengujian

`tests/Feature/ExampleTest.php` memakai `RefreshDatabase` dan seeder. Test
memastikan:

- halaman `/` merespons HTTP 200;
- teks Wisata Donggia muncul;
- teks Ammatoa Kajang muncul.

Perintah:

```powershell
php artisan test
```

## 13. Deployment publik

GitHub Pages tidak dapat menjalankan PHP/Laravel secara langsung. Workflow
`.github/workflows/pages.yml` menyelesaikan masalah tersebut dengan:

1. memasang PHP 8.5;
2. menginstal dependency Composer;
3. membuat database SQLite sementara;
4. menjalankan migration dan seeder;
5. menjalankan Laravel secara lokal untuk merender halaman;
6. menyimpan hasil render sebagai `public/index.html`;
7. mengunggah folder `public` sebagai artifact GitHub Pages.

Karena itu, website publik dapat dibuka langsung tanpa server PHP. Snapshot
tersebut tetap memiliki tampilan dan interaksi JavaScript, tetapi database
tidak dijalankan di GitHub Pages. Untuk mengelola data secara dinamis, aplikasi
Laravel perlu ditempatkan pada hosting PHP dengan database.

## 14. Ringkasan

Laravel mengubah aplikasi dari halaman HTML statis menjadi aplikasi MVC.
Database mengelola kategori dan destinasi, controller mengambil data,
Blade merender kartu destinasi, CSS/JavaScript mempertahankan tampilan dan
interaksi, serta migration/seeder membuat data dapat direproduksi.
