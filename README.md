# HariKu

Aplikasi desktop pencatat kebiasaan harian (habit tracker) dan jadwal mingguan. Setiap kebiasaan yang dicentang memberi EXP dan poin. EXP menaikkan level, poin bisa ditukar dengan hadiah buatan sendiri.

![Halaman Hari Ini di HariKu](docs/gambar/hari-ini.png)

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

## Tampilan

| Kebiasaan | Jadwal |
|---|---|
| ![Kebiasaan](docs/gambar/kebiasaan.png) | ![Jadwal](docs/gambar/jadwal.png) |
| **Hadiah** | **Laporan** |
| ![Hadiah](docs/gambar/hadiah.png) | ![Laporan](docs/gambar/laporan.png) |

Tampilan di HP:

<img src="docs/gambar/hp.png" alt="HariKu di layar HP" width="260">

## Teknologi dan penerapannya

| Bagian | Dipakai di |
|---|---|
| UI Framework: Tailwind CSS | `frontend/src/gaya.css`, class di semua file `.vue` |
| Vue 3 + Vite, vue-router (hash) | `frontend/src` |
| Variabel, fungsi, if/switch, array, perulangan | `fungsi.js`, `HariIni.vue`, `Laporan.vue`, `Utama.php` |
| Library JS sebagai file di dalam project: Tabulator, SweetAlert2, Highcharts, html2pdf | `index.html`, `frontend/public/plugin` |
| Offline Storage (localStorage) | `fungsi.js` (simpanPengguna, ambilPengguna, ambilTema) |
| API Laravel: controller `Utama`, model `Mdata`, respons `kode`/`status`/`data` | `backend/app` |
| Pemeriksaan isian di API: nama, jam, harga, dan ganti tingkat | `Utama.php` (cekNama, cekJadwal, cekHadiah, updateKebiasaan) |
| Client Handler (fetch GET/POST) | `fungsi.js` (kirimData), `Tentang.vue` |
| PDF server mPDF | `Utama.php` (cetakLaporan), `cetaklaporan.blade.php` |
| Obfuscate, mengacak kode JS hasil build | `frontend/obfuscate.js`, dijalankan oleh `buat-desktop.bat` |
| Aplikasi desktop NW.js | `buat-desktop.bat`, `frontend/nw-package.json` |

## Struktur folder penting

```
backend/
  app/Http/Controllers/Utama.php   -> menerima request, membalas JSON
  app/Models/Mdata.php             -> semua query SQL
  routes/api.php                   -> daftar alamat API
  resources/views/cetaklaporan.blade.php -> tampilan PDF mPDF
  database/hariku.sql              -> database + data contoh
frontend/
  index.html                       -> memuat library dari public/plugin
  obfuscate.js                     -> mengacak kode JS hasil build
  nw-package.json                  -> manifest NW.js, disalin menjadi package.json
  vite.config.js                   -> memasang plugin Vue dan Tailwind
  public/plugin/                   -> library offline: bootstrap-icons, tabulator, sweetalert2, highcharts, html2pdf
  src/gaya.css                     -> warna, mode gelap, dan class buatan sendiri (.tombol, .isian, .stabilo)
  src/fungsi.js                    -> fungsi bantu (localStorage, fetch, pesan, tema, level)
  src/router.js                    -> daftar halaman
  src/Home.vue, src/components/    -> Sidebar, Navbar (HP), MenuBawah (HP), Profil, Footer
  src/contents/                    -> isi setiap halaman
```

## Mengganti warna

Semua warna ada di bagian atas `frontend/src/gaya.css`. Ubah `--color-aksen` untuk mengganti warna utama; bagian `.dark` berisi warna mode gelap.

## Cara menjalankan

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

## Aplikasi desktop (NW.js)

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

## Versi lama

Versi sebelumnya bertema pixel dan ada di repositori [rihlah-quest](https://github.com/HafidzFatahKJ/rihlah-quest).

## Catatan

Supaya mudah dipelajari, login dibuat sederhana: setelah masuk, `id_pengguna` disimpan di localStorage dan dikirim di setiap request. Server tidak memeriksa token, jadi jalankan hanya di komputer sendiri dan jangan dipasang di internet.

Isian diperiksa dua kali: di form Vue supaya pesannya cepat muncul, dan di `Utama.php` karena API bisa dipanggil tanpa lewat form.

Highcharts gratis untuk pemakaian pribadi dan pendidikan. Pemakaian komersial butuh [lisensi](https://www.highcharts.com/license).

## Tentang

Dibuat oleh Hafidz Fatah Kamaluddin Jabbar untuk UAS Pemrograman Platform Desktop, semester 3.
