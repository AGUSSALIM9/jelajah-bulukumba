# Rancangan Algoritma Aplikasi Jelajah Bulukumba

## 1. Tujuan

Aplikasi ini membantu pengunjung mengenal destinasi wisata di Bulukumba, mencari
destinasi, menyaringnya berdasarkan kategori, dan membuka lokasi destinasi pada
peta.

## 2. Input, proses, dan output

| Bagian | Keterangan |
| --- | --- |
| Input | Pilihan kategori, kata kunci pencarian, serta tindakan pengguna pada navigasi dan tautan lokasi. |
| Proses | Membaca data destinasi, mencocokkan kata kunci dan kategori, lalu memperbarui daftar hasil. |
| Output | Daftar destinasi yang cocok, jumlah hasil, atau pesan jika hasil tidak ditemukan. |

Data destinasi yang direncanakan meliputi nama, kategori, deskripsi, lokasi,
tautan peta, dan informasi foto. Foto Donggia belum dimasukkan karena foto
aslinya belum tersedia.

## 3. Urutan kerja aplikasi

1. Mulai aplikasi dan tampilkan halaman beranda.
2. Tampilkan daftar destinasi dan kategori.
3. Pengguna dapat memilih kategori atau mengetik kata kunci.
4. Aplikasi mencocokkan destinasi dengan kategori **dan** kata kunci.
5. Tampilkan hasil yang cocok beserta jumlahnya.
6. Jika tidak ada hasil, tampilkan pesan bahwa destinasi tidak ditemukan.
7. Jika pengguna memilih destinasi, buka tautan lokasi pada peta.
8. Ulangi pencarian saat kategori atau kata kunci berubah.
9. Selesai saat pengguna menutup halaman.

## 4. Pseudocode pencarian dan filter

```text
ALGORITMA CARI_DESTINASI

INPUT:
    daftar_destinasi
    kategori_aktif
    kata_kunci

PROSES:
    hasil <- daftar kosong
    kata_kunci <- huruf_kecil(hapus_spasi_tepi(kata_kunci))

    UNTUK setiap destinasi DALAM daftar_destinasi:
        cocok_kategori <-
            (kategori_aktif = "semua")
            ATAU (destinasi.kategori = kategori_aktif)

        teks_pencarian <- huruf_kecil(
            destinasi.nama + " " +
            destinasi.kategori + " " +
            destinasi.deskripsi + " " +
            destinasi.lokasi
        )

        cocok_kata_kunci <-
            (kata_kunci kosong)
            ATAU (teks_pencarian mengandung kata_kunci)

        JIKA cocok_kategori DAN cocok_kata_kunci:
            tambahkan destinasi ke hasil
        AKHIR JIKA
    SELESAI UNTUK

OUTPUT:
    JIKA jumlah(hasil) > 0:
        tampilkan hasil
        tampilkan jumlah(hasil) + " destinasi ditemukan"
    SELAIN ITU:
        tampilkan "Belum ada destinasi yang cocok"
    AKHIR JIKA
SELESAI
```

## 5. Pseudocode membuka lokasi

```text
ALGORITMA BUKA_LOKASI

INPUT: destinasi yang dipilih

JIKA destinasi memiliki tautan_peta:
    buka tautan_peta pada tab baru
SELAIN ITU:
    tampilkan informasi bahwa lokasi belum tersedia
AKHIR JIKA

SELESAI
```

## 6. Flowchart

```mermaid
flowchart TD
    A([Mulai]) --> B[Tampilkan beranda dan daftar destinasi]
    B --> C[Pengguna memilih kategori atau memasukkan kata kunci]
    C --> D[Periksa setiap destinasi]
    D --> E{Kategori cocok?}
    E -- Tidak --> I[Periksa destinasi berikutnya]
    E -- Ya --> F{Kata kunci cocok?}
    F -- Tidak --> I
    F -- Ya --> G[Tambahkan ke daftar hasil]
    G --> I
    I --> J{Masih ada destinasi?}
    J -- Ya --> D
    J -- Tidak --> K{Ada hasil?}
    K -- Ya --> L[Tampilkan daftar dan jumlah hasil]
    K -- Tidak --> M[Tampilkan pesan hasil tidak ditemukan]
    L --> N{Pengguna memilih lokasi?}
    M --> C
    N -- Ya --> O[Buka lokasi pada peta]
    O --> C
    N -- Tidak --> C
```

## 7. Catatan implementasi

- Pencarian tidak membedakan huruf besar dan kecil serta mengabaikan spasi di
  awal dan akhir kata kunci.
- Jika kategori yang dipilih adalah **Semua**, kategori tidak membatasi hasil.
- Jika kategori dan kata kunci dipilih bersamaan, destinasi harus memenuhi
  keduanya.
- Database PostgreSQL pada `database.sql` merupakan rancangan data terpisah.
  Aplikasi web saat ini belum mengambil data secara langsung dari database.
- Aplikasi tidak memerlukan akun pengguna untuk melihat destinasi.
