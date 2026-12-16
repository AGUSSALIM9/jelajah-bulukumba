# Penjelasan Kode Aplikasi Jelajah Bulukumba

Dokumen ini menjelaskan fungsi berkas, bagian kode, alur kerja, dan rancangan
database pada aplikasi promosi wisata **Jelajah Bulukumba — Agus Salim**.

## 1. Gambaran umum

Aplikasi ini adalah website statis: halaman dibentuk dari HTML, tampilannya
diatur dengan CSS, dan interaksi pencarian/filter dijalankan oleh JavaScript di
browser pengunjung. Website saat ini tidak memanggil server aplikasi dan belum
mengambil data dari database PostgreSQL.

Teknologi yang digunakan:

- **HTML5** untuk struktur dan isi halaman.
- **CSS3** untuk warna, tata letak, tipografi, animasi ringan, dan tampilan
  responsif.
- **JavaScript** untuk pencarian destinasi, filter kategori, dan menu seluler.
- **PostgreSQL** sebagai rancangan database terpisah di `database.sql`.
- **GitHub Actions dan GitHub Pages** untuk menerbitkan website.

Website publik: <https://agussalim9.github.io/jelajah-bulukumba/>

## 2. Struktur berkas

| Berkas | Fungsi |
| --- | --- |
| `index.html` | Konten halaman, enam kartu destinasi, filter, kolom pencarian, dan navigasi. |
| `styles.css` | Gaya visual desktop/ponsel dan dukungan pengurangan gerakan. |
| `script.js` | Logika filter destinasi, pencarian, status hasil, dan menu seluler. |
| `agus-salim.jpg` | Foto yang digunakan pada identitas/brand di header dan footer. |
| `database.sql` | Skema PostgreSQL, data kategori/destinasi, trigger, dan contoh query. |
| `algoritma.md` | Tujuan, input-proses-output, pseudocode, dan flowchart Mermaid. |
| `flowchart.svg` | Flowchart dalam format gambar vektor yang dapat dibuka atau dicetak. |
| `.github/workflows/pages.yml` | Otomatisasi deployment ke GitHub Pages. |
| `README.md` | Informasi proyek, cara menjalankan, dan tautan website/repository. |

## 3. Cara kerja website

1. Browser membuka `index.html`.
2. HTML membangun isi halaman dan memuat `styles.css` serta `script.js`.
3. Kartu destinasi sudah tersedia di HTML; JavaScript tidak mengambilnya dari
   database atau API.
4. Ketika pengunjung memilih kategori atau mengetik kata kunci, JavaScript
   mencocokkan kedua kriteria dan menyembunyikan kartu yang tidak sesuai.
5. Link pada kartu membuka pencarian lokasi di Google Maps pada tab baru.
6. Ketika perubahan pada branch `main` di-push ke GitHub, workflow Pages
   menerbitkan ulang website.

## 4. Penjelasan `index.html`

### 4.1 Bagian `head`

`<!doctype html>` menyatakan bahwa dokumen menggunakan HTML modern. Atribut
`lang="id"` memberi tahu browser dan teknologi bantu bahwa bahasa halaman adalah
Bahasa Indonesia.

Di dalam `<head>`:

- `charset="UTF-8"` mendukung huruf dan simbol, termasuk karakter Bahasa
  Indonesia.
- `viewport` menyesuaikan lebar halaman dengan layar perangkat seluler.
- `description` memberi ringkasan halaman untuk mesin pencari dan pratinjau.
- `theme-color` menyarankan warna tema browser pada perangkat yang mendukungnya.
- `<title>` menetapkan judul tab browser.
- `preconnect` meminta browser mempersiapkan koneksi ke host gambar Unsplash.
- `<link rel="stylesheet">` memuat CSS lokal.
- `<script defer>` memuat JavaScript lokal dan menjalankannya setelah HTML
  selesai diparsing. Karena itu, elemen HTML sudah tersedia saat JavaScript
  mencari tombol, kartu, atau input.

### 4.2 Navigasi dan aksesibilitas

Tautan `skip-link` mengarah ke `#konten`. Pengguna keyboard dapat melewati menu
dan langsung menuju isi utama.

`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, dan `<footer>` adalah
elemen semantik. Nama elemen menjelaskan peran isinya kepada browser, mesin
pencari, dan pembaca layar.

Foto brand memiliki `alt=""` karena informasi nama pemilik sudah tersedia di
teks brand; pembaca layar tidak perlu mengulang informasi yang sama. Tombol
menu memakai `aria-expanded` untuk menyatakan apakah menu sedang terbuka.
`aria-controls` menghubungkan tombol dengan elemen navigasi. Label `aria-*`,
`aria-live`, dan `aria-labelledby` membantu teknologi bantu memahami hubungan
dan pembaruan konten.

### 4.3 Bagian halaman

- **Header** berisi foto brand, tulisan “Jelajah Bulukumba”, nama Agus Salim,
  tautan navigasi, dan tombol menu yang ditampilkan pada layar kecil.
- **Hero/beranda** menampilkan judul utama, gambar latar, ringkasan, dan tombol
  menuju destinasi.
- **Pengenalan** berisi ringkasan Bulukumba, catatan sejarah nama, dan tiga
  keistimewaan.
- **Destinasi** menampilkan enam kartu: Tanjung Bira, Tebing Apparalang,
  Wisata Donggia, Pantai Bara, Ammatoa Kajang, dan Kapal Phinisi.
- **Pengalaman** berisi ajakan mengenal alam dan budaya Bulukumba.
- **Panduan** memuat saran merencanakan rute, menghormati adat, dan menjaga
  kebersihan.
- **Footer** mengulang identitas brand dan menyediakan tautan kembali ke atas.

### 4.4 Data kategori dan pencarian

Setiap kartu destinasi adalah `<article>` dan memiliki atribut data. Contoh:

```html
<article
  class="destination-card"
  data-category="alam"
  data-search="donggia wisata kecamatan kindang bulukumba alam"
>
  ...
</article>
```

- `class="destination-card"` digunakan JavaScript untuk menemukan seluruh
  kartu dan CSS untuk mengatur penampilannya.
- `data-category` adalah kategori yang dibandingkan dengan filter aktif.
- `data-search` adalah kata tambahan yang dapat dicocokkan saat mencari.
- Isi teks kartu, seperti nama dan deskripsi, juga ikut dicari oleh JavaScript.

Tombol kategori menyimpan nilai pada `data-filter`, misalnya `pantai` atau
`budaya`. Kolom `<input type="search">` menerima kata pencarian. `id` seperti
`destination-search`, `empty-state`, dan `results-status` menjadi pengenal yang
digunakan JavaScript.

### 4.5 Tautan peta dan gambar

Kartu destinasi mengarah ke URL pencarian Google Maps. `target="_blank"`
membuka tautan di tab baru, sedangkan `rel="noopener noreferrer"` mencegah tab
yang dibuka mengakses konteks tab asal dan tidak mengirim informasi referrer.

Teks alternatif (`alt`) menerangkan gambar kepada pembaca layar atau saat gambar
tidak berhasil dimuat. `loading="lazy"` menunda pemuatan gambar yang belum
terlihat agar halaman awal lebih ringan. Foto Kajang dan Phinisi mencantumkan
kredit serta lisensi Wikimedia Commons di halaman.

Foto lanskap Unsplash digunakan sebagai ilustrasi. Foto Donggia asli belum
tersedia; kartu website saat ini menggunakan gambar ilustrasi dan
`database.sql` menyimpan Donggia tanpa URL gambar (`NULL`).

## 5. Penjelasan `styles.css`

### 5.1 Variabel dan aturan dasar

Blok `:root` menyimpan nilai warna serta pilihan font sebagai custom properties,
contohnya `--ink`, `--paper`, dan `--green`. Aturan seperti
`color: var(--ink)` menggunakan nilai tersebut. Mengubah variabel memudahkan
penyesuaian tema tanpa mencari dan mengganti nilai warna berulang kali.

Aturan `* { box-sizing: border-box; }` membuat padding dan border ikut
diperhitungkan di dalam ukuran elemen. Aturan dasar pada `body`, `a`, `button`,
dan `input` menjaga tampilan awal konsisten.

### 5.2 Komponen visual

CSS mengelompokkan aturan berdasarkan bagian halaman:

- `.site-header`, `.brand`, dan `.site-nav` mengatur header dan navigasi.
- `.hero` dan `.hero-image` membentuk bagian pembuka dengan foto latar.
- `.section-wrap`, `.intro`, dan `.history-note` mengatur pengenalan dan
  sejarah.
- `.destination-tools`, `.filter-chip`, `.search-box`, dan `.destination-grid`
  mengatur kontrol filter/pencarian serta tata letak kartu.
- `.card-image`, `.card-tag`, dan `.card-info` mengatur foto, label, dan
  deskripsi masing-masing destinasi.
- `.experience` dan `.guide` mengatur bagian pengalaman dan panduan.
- `.site-footer` mengatur bagian penutup.

Grid dan Flexbox digunakan untuk menyusun elemen. `object-fit: cover` mengisi
kotak gambar sambil mempertahankan perbandingan gambar; `overflow: hidden`
memotong bagian gambar yang keluar dari kartu. Efek `transform: scale(...)`
memberi pembesaran ringan ketika gambar diarahkan kursor.

Kelas `visually-hidden` menyembunyikan label secara visual, tetapi tetap
menyediakannya bagi teknologi bantu. `:focus-visible` menampilkan garis fokus
agar elemen aktif mudah dikenali saat navigasi menggunakan keyboard.

### 5.3 Tampilan responsif

`@media` menerapkan aturan khusus berdasarkan lebar layar:

- Di atas 1500 piksel, lebar konten dibatasi agar baris teks tidak terlalu
  panjang.
- Pada lebar maksimal 800 piksel, menu desktop berubah menjadi tombol menu,
  ruang tepi mengecil, dan beberapa bagian beralih menjadi satu kolom.
- Pada lebar maksimal 540 piksel, kartu destinasi ditumpuk satu kolom dan
  kontrol pencarian/kategori disusun vertikal.
- `@media (prefers-reduced-motion: reduce)` mengurangi animasi dan scroll halus
  jika pengunjung mengaktifkan preferensi pengurangan gerakan di perangkatnya.

## 6. Penjelasan `script.js`

### 6.1 Mengambil elemen halaman dan state

```js
const filterButtons = [...document.querySelectorAll(".filter-chip")];
const destinationCards = [...document.querySelectorAll(".destination-card")];
const searchInput = document.querySelector("#destination-search");
let activeFilter = "semua";
```

`querySelectorAll` mengambil semua tombol filter atau kartu. Operator `...`
(spread) mengubah hasil NodeList menjadi array sehingga dapat digunakan dalam
perulangan `for...of`. `querySelector` mengambil satu elemen berdasarkan ID.
Variabel `activeFilter` menyimpan kategori yang sedang dipilih dan dimulai dari
`semua`.

### 6.2 Fungsi `updateDestinations()`

Fungsi ini dijalankan setiap kali kata kunci atau kategori berubah:

1. Membaca input, menghapus spasi di awal/akhir dengan `trim()`, lalu mengubah
   teks menjadi huruf kecil menurut locale Indonesia.
2. Mengunjungi setiap kartu destinasi.
3. Memeriksa kecocokan kategori. Filter `semua` cocok dengan semua kategori;
   filter lain harus sama dengan nilai `data-category`.
4. Menggabungkan `data-search` dengan teks kartu, lalu memeriksa apakah
   gabungan teks itu mengandung kata kunci.
5. Menggunakan operator logika `&&`: kartu hanya tampil jika **kategori dan
   kata kunci sama-sama cocok**.
6. Mengatur properti `hidden` untuk menyembunyikan atau menampilkan kartu dan
   menghitung jumlah kartu yang cocok.
7. Menampilkan pesan kosong jika jumlah hasil nol.
8. Memperbarui `results-status` ketika pencarian/filter digunakan, misalnya
   “2 destinasi ditemukan”. Saat belum ada filter atau kata kunci, status
   dikosongkan.

`textContent` digunakan untuk mengisi status sebagai teks biasa, bukan
menafsirkan input pengunjung sebagai HTML.

### 6.3 Tombol filter dan kolom pencarian

Setiap tombol filter mendapatkan event `click`. Saat tombol ditekan:

- `button.dataset.filter` dibaca sebagai kategori aktif.
- Kelas `is-active` diperbarui agar tombol aktif terlihat berbeda.
- `aria-pressed` diubah menjadi `"true"` hanya pada tombol aktif, sehingga
  status pilihan juga tersedia bagi teknologi bantu.
- Fungsi `updateDestinations()` dipanggil untuk memperbarui daftar.

Kolom pencarian memiliki event `input`. Artinya, hasil diperbarui saat pengguna
mengetik atau menghapus teks, tanpa perlu menekan tombol kirim.

### 6.4 Menu navigasi seluler

Tombol menu membaca nilai `aria-expanded`, membalik nilainya, memperbarui label
“Buka navigasi”/“Tutup navigasi”, dan menambahkan atau menghapus kelas
`is-open`. CSS menggunakan kelas tersebut untuk menampilkan menu.

Ketika sebuah tautan di dalam menu diklik, event klik akan merambat ke
`siteNav`. Pemeriksaan `event.target.closest("a")` mendeteksi apakah klik
berasal dari tautan. Jika ya, menu ditutup dan atribut aksesibilitas
dikembalikan ke status tertutup.

## 7. Penjelasan `database.sql`

### 7.1 Transaksi dan tabel

`BEGIN` memulai transaksi dan `COMMIT` menyimpan seluruh perubahan. Jika
eksekusi mengalami kegagalan sebelum commit, transaksi dapat dibatalkan agar
database tidak menyimpan perubahan setengah jalan.

Terdapat dua tabel:

1. **`categories`** menyimpan kategori Pantai, Budaya, dan Alam.
2. **`destinations`** menyimpan nama, kategori, slug, ringkasan, lokasi, link
   peta, informasi foto, status publikasi, dan urutan tampilan.

Kolom `id` memakai `GENERATED ... AS IDENTITY` untuk membuat angka identitas
otomatis. `PRIMARY KEY` menjadikan ID kunci unik tabel. `slug` juga dibuat
`UNIQUE` agar alamat/nama versi ringkas tidak berulang.

`category_id` adalah foreign key yang menghubungkan destinasi ke kategori.
Relasinya **satu kategori mempunyai banyak destinasi**. `ON UPDATE CASCADE`
meneruskan perubahan ID kategori ke relasinya, sedangkan `ON DELETE RESTRICT`
mencegah kategori dihapus ketika masih dipakai destinasi.

### 7.2 Validasi dan indeks

- `NOT NULL` mewajibkan nilai diisi.
- `DEFAULT` memberi nilai awal apabila nilai tidak disertakan.
- `CHECK (sort_order >= 0)` dan pemeriksaan serupa membatasi urutan pada angka
  nol atau lebih.
- `image_status` hanya menerima `verified`, `illustration`, atau `missing`.
- Constraint `destinations_image_status_consistency` memastikan foto
  berstatus `missing` memiliki `image_url` kosong (`NULL`), sedangkan foto
  berstatus `verified` atau `illustration` harus memiliki URL.
- Indeks `idx_destinations_category_order` membantu query yang menyaring
  berdasarkan kategori dan mengurutkan berdasarkan urutan tampilan.

### 7.3 Trigger waktu perubahan

Fungsi PostgreSQL `update_destination_timestamp()` mengisi
`NEW.updated_at` dengan waktu saat ini. Trigger
`trg_destinations_updated_at` menjalankan fungsi tersebut sebelum setiap baris
destinasi diperbarui. Dengan demikian, waktu pembaruan tidak harus diisi manual
oleh aplikasi.

### 7.4 Data awal dan upsert

Bagian `INSERT` pertama memasukkan tiga kategori. `ON CONFLICT (slug) DO
UPDATE` memperbarui kategori yang slug-nya sudah ada, bukan membuat duplikat.

Bagian `VALUES` berikutnya berisi enam destinasi. Data itu digabungkan dengan
tabel kategori menggunakan `JOIN categories AS c ON c.slug =
d.category_slug` untuk mendapatkan `category_id`. `ON CONFLICT (slug) DO
UPDATE` membuat pengisian ulang skrip memperbarui destinasi dengan slug yang
sama.

Donggia sengaja memakai `NULL` untuk URL/keterangan gambar dan status `missing`
karena foto aslinya belum tersedia. Komentar `SELECT` di akhir file adalah
contoh query untuk melihat destinasi beserta kategori atau mencari destinasi
budaya.

**Penting:** database ini adalah rancangan tersendiri. Website yang berjalan
sekarang menggunakan kartu yang ditulis langsung di `index.html`; website
belum terhubung ke PostgreSQL. Untuk menjalankan skrip, gunakan database
PostgreSQL melalui pgAdmin atau `psql`.

## 8. Algoritma dan flowchart

`algoritma.md` menjelaskan tujuan aplikasi, input-proses-output, urutan kerja,
pseudocode pencarian/filter, dan flowchart Mermaid. Pokok algoritmanya:

```text
Untuk setiap destinasi:
    cocok kategori = filter "semua" atau kategori sama
    cocok kata kunci = kata kunci kosong atau teks destinasi memuat kata kunci
    tampilkan destinasi jika kedua kondisi cocok
```

`flowchart.svg` adalah gambar vektor yang merangkum alur serupa. Berkas SVG
dapat dibuka di browser atau dicetak tanpa kehilangan ketajaman saat ukurannya
diubah.

## 9. Penjelasan workflow GitHub Pages

`.github/workflows/pages.yml` adalah konfigurasi GitHub Actions:

- Workflow berjalan saat ada `push` ke branch `main`, atau saat dijalankan
  manual melalui `workflow_dispatch`.
- `permissions` memberikan izin yang dibutuhkan untuk membaca berkas sumber
  dan menerbitkan Pages.
- `concurrency` membatasi deployment aktif ke satu grup dan membatalkan
  deployment lama yang masih berjalan jika ada pembaruan baru.
- Job berjalan di `ubuntu-latest`.
- `actions/checkout` mengambil berkas repository.
- `actions/configure-pages` menyiapkan konfigurasi Pages.
- `actions/upload-pages-artifact` mengunggah isi website sebagai artifact
  deployment.
- `actions/deploy-pages` menerbitkan artifact tersebut dan menyediakan URL
  hasil deployment.

Karena website statis, tidak ada tahap kompilasi/build. GitHub Pages menyajikan
berkas HTML, CSS, JavaScript, gambar, dan dokumen langsung dari hasil
deployment.

## 10. Ketergantungan dan keterbatasan

- Website tidak memerlukan login pengunjung, server backend, ataupun build
  project.
- Google Fonts, foto Unsplash, foto Wikimedia Commons, dan Google Maps adalah
  layanan eksternal. Gambar atau font eksternal memerlukan koneksi internet.
- Foto Unsplash merupakan ilustrasi, bukan dokumentasi foto asli setiap lokasi.
- Kartu Donggia menyampaikan agar pengunjung memastikan akses terbaru kepada
  warga setempat; lokasi dapat berubah atau memerlukan izin.
- Informasi sejarah dan akses wisata harus diperiksa kembali jika akan
  digunakan sebagai informasi resmi.

## 11. Cara mengubah proyek

- **Mengubah judul, deskripsi, atau kartu wisata:** edit konten di `index.html`.
- **Mengubah kata pencarian atau kategori kartu:** sesuaikan
  `data-search`/`data-category` pada kartu, dan nilai `data-filter` pada tombol.
- **Mengubah warna, ukuran, atau tata letak:** edit variabel dan aturan di
  `styles.css`.
- **Mengubah cara pencarian/filter/menu bekerja:** edit `script.js`.
- **Mengubah rancangan data PostgreSQL:** edit `database.sql`.
- **Memperbarui penjelasan atau algoritma:** edit berkas Markdown terkait.
- **Menerbitkan perubahan:** commit lalu push ke `main`; GitHub Actions akan
  menjalankan deployment.

## 12. Ringkasan untuk presentasi

“Jelajah Bulukumba adalah website statis promosi wisata yang dibuat dengan
HTML, CSS, dan JavaScript. HTML menyusun konten destinasi dan informasi
wisata, CSS membuat tampilan responsif untuk desktop maupun ponsel, dan
JavaScript menjalankan pencarian, filter kategori, serta menu seluler. Data
PostgreSQL dirancang terpisah dalam `database.sql`, sehingga versi website
saat ini belum membaca data langsung dari database. Website dipublikasikan
melalui GitHub Pages dengan workflow GitHub Actions.”
