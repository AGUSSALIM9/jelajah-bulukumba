# Jelajah Bulukumba — Agus Salim

Situs promosi wisata statis untuk mengenalkan destinasi, budaya, dan panduan
berkunjung di Bulukumba, khususnya Kecamatan Kindang.

## Menjalankan secara lokal

Buka `index.html` di browser. Untuk menjalankan server lokal, buka terminal di
folder proyek dan jalankan:

```powershell
python -m http.server 8000
```

Kemudian kunjungi `http://localhost:8000`.

## Publikasi dengan GitHub Pages

Workflow pada `.github/workflows/pages.yml` menerbitkan situs setiap kali ada
push ke branch `main`. Setelah membuat repository GitHub:

1. Pastikan branch utama bernama `main`, lalu push berkas proyek.
2. Pada repository, buka **Settings → Pages**.
3. Pilih **GitHub Actions** sebagai sumber publikasi.
4. Tunggu workflow selesai. Alamat situs akan berbentuk
   `https://<nama-pengguna-github>.github.io/<nama-repository>/`.

Situs ini tidak memerlukan proses build atau backend. Foto Wikimedia Commons
ditampilkan bersama atribusi dan lisensinya pada halaman; foto destinasi lain
bersifat ilustrasi.
