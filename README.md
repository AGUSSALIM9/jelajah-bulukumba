# Jelajah Bulukumba — Agus Salim

Situs promosi wisata statis untuk mengenalkan destinasi, budaya, dan panduan
berkunjung di Bulukumba, khususnya Kecamatan Kindang.

## Tautan publik

- Website: <https://agussalim9.github.io/jelajah-bulukumba/>
- Repository: <https://github.com/AGUSSALIM9/jelajah-bulukumba>
- Penjelasan kode: [`penjelasan-kode.md`](./penjelasan-kode.md)

## Menjalankan secara lokal

Buka `index.html` di browser. Untuk menjalankan server lokal, buka terminal di
folder proyek dan jalankan:

```powershell
python -m http.server 8000
```

Kemudian kunjungi `http://localhost:8000`.

## Pembaruan website

Workflow pada `.github/workflows/pages.yml` menerbitkan ulang situs secara
otomatis setiap kali ada perubahan yang di-push ke branch `main`.

Situs ini tidak memerlukan proses build atau backend. Foto Wikimedia Commons
ditampilkan bersama atribusi dan lisensinya pada halaman; foto destinasi lain
bersifat ilustrasi.
