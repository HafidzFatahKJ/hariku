<img src="docs/gambar/kepala.png" width="100%" alt="HariKu, aplikasi desktop pencatat kebiasaan dan jadwal mingguan">

Aplikasi desktop pencatat kebiasaan harian (habit tracker) dan jadwal mingguan. Setiap kebiasaan yang dicentang memberi EXP dan poin. EXP menaikkan level, poin bisa ditukar dengan hadiah buatan sendiri.

## Tampilan

<table>
  <tr>
    <td width="50%" align="center"><img src="docs/gambar/hari-ini.png" alt="Hari Ini"><br><b>Hari Ini</b></td>
    <td width="50%" align="center"><img src="docs/gambar/kebiasaan.png" alt="Kebiasaan"><br><b>Kebiasaan</b></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="docs/gambar/jadwal.png" alt="Jadwal"><br><b>Jadwal</b></td>
    <td width="50%" align="center"><img src="docs/gambar/laporan.png" alt="Laporan"><br><b>Laporan</b></td>
  </tr>
</table>

Di layar HP, menu pindah ke bawah:

<p align="center"><img src="docs/gambar/hp.png" alt="HariKu di layar HP" width="240"></p>

## Fitur

| Menu | Isi |
|---|---|
| Masuk / Buat akun | Login. Data pengguna disimpan di localStorage. |
| Hari Ini | Tabel 7 hari terakhir: centang kebiasaan, stabilo untuk hari yang selesai, jadwal hari ini. Level dan poin ada di sidebar. |
| Kebiasaan | CRUD (tambah, lihat, edit, hapus) dengan Tabulator, form `<dialog>`, dan SweetAlert2. |
| Jadwal | CRUD jadwal, tampil sebagai kolom Senin sampai Minggu. Di HP tampil per hari. |
| Hadiah | CRUD hadiah, lalu tukar dengan poin. |
| Kategori | CRUD kategori kebiasaan. |
| Laporan | Grafik Highcharts, PDF ringkas (html2pdf), PDF lengkap (mPDF). |
| Tentang | Cara memakai, identitas, dan cek status API. |

Tampilan bisa diganti ke mode terang atau gelap, dan menyesuaikan ukuran HP, tablet, dan desktop.

Aturan: kebiasaan mudah memberi +10 EXP dan +5 poin, sedang +20 dan +10, sulit +30 dan +15. Setiap 100 EXP, level naik 1. Tingkat kebiasaan tidak bisa diganti selama hari ini sudah dicentang, supaya EXP yang ditarik saat batal selalu sama dengan yang diberikan.

## Teknologi

| Bagian | Dipakai |
|---|---|
| Antarmuka | Vue 3, Vite, Tailwind CSS |
| Backend | Laravel (PHP) |
| Database | MySQL atau MariaDB |
| Desktop | NW.js |
| Tabel dan grafik | Tabulator, Highcharts |
| PDF | html2pdf, mPDF |

Penerapannya di kode dan struktur folder dijelaskan di [catatan teknis](docs/catatan-teknis.md).

## Menjalankan

1. Nyalakan MySQL/MariaDB (misalnya dari XAMPP).
2. Import file `backend/database/hariku.sql` lewat phpMyAdmin. File ini membuat database `hariku`. Import ulang akan mengembalikan data ke contoh awal.
3. Pertama kali saja, pasang paket:

```powershell
cd backend
composer install
copy .env.example .env
php artisan key:generate
cd ..\frontend
npm install
```

4. Klik dua kali `jalankan.bat`. Backend berjalan di http://localhost:8000 dan frontend di http://localhost:5173.

Akun contoh: email `demo@hariku.test`, password `password`.

<details>
<summary><b>Membuat aplikasi desktop (NW.js)</b></summary>
<br>

Unduh [NW.js](https://nwjs.io) versi Windows x64, lalu ekstrak isinya ke folder `nwjs` di sebelah `buat-desktop.bat`. Lokasi lain bisa diberikan langsung: `buat-desktop.bat "C:\lokasi\nwjs"`.

Klik dua kali `buat-desktop.bat`. Langkahnya:

1. `npm run build` untuk membuat folder `frontend/dist`.
2. `npm run obfuscate` untuk mengacak kode JS di `dist/assets`. Kode asli di `src` tidak berubah.
3. Menyalin NW.js ke folder `HariKu-Desktop`.
4. Menyalin folder `dist` dan manifest `package.json` (dari `frontend/nw-package.json`) ke dalamnya.
5. Membungkusnya menjadi `HariKu-Desktop.zip` sebagai versi portable.

```
HariKu-Desktop/
  nw.exe          <- buka ini untuk menjalankan aplikasi
  package.json    <- manifest NW.js (name, version, main, window)
  dist/           <- hasil build Vue
  ...file NW.js lainnya
```

Aplikasi desktop mengambil data dari `http://localhost:8000/api/`, jadi backend Laravel dan MySQL harus dinyalakan dulu (`jalankan.bat`). Internet tidak dibutuhkan, karena semua library disimpan di `frontend/public/plugin` dan ikut disalin ke `dist`. Internet hanya dipakai saat memasang paket pertama kali (`composer install` dan `npm install`).

</details>

## Versi lama

Versi sebelumnya bertema pixel dan ada di repositori [rihlah-quest](https://github.com/HafidzFatahKJ/rihlah-quest).

## Catatan

Supaya mudah dipelajari, login dibuat sederhana: setelah masuk, `id_pengguna` disimpan di localStorage dan dikirim di setiap request. Server tidak memeriksa token, jadi jalankan hanya di komputer sendiri dan jangan dipasang di internet.

Isian diperiksa dua kali: di form Vue supaya pesannya cepat muncul, dan di `Utama.php` karena API bisa dipanggil tanpa lewat form.

Highcharts gratis untuk pemakaian pribadi dan pendidikan. Pemakaian komersial butuh [lisensi](https://www.highcharts.com/license).

## Tentang

Dibuat oleh Hafidz Fatah Kamaluddin Jabbar untuk UAS Pemrograman Platform Desktop, semester 3.
