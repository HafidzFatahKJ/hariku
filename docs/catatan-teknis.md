# Catatan teknis

## Penerapan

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

## Struktur folder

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
