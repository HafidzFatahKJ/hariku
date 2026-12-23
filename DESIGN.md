# DESIGN.md: HariKu

Aturan tampilan HariKu. Baca file ini sebelum mengubah atau menambah halaman.

**Referensi**
- Utama: [analisis desain Basecamp oleh getdesign.md](https://getdesign.md/basecamp/design-md): isi langsung di halaman, satu warna aksi, stabilo kuning.
- Bentuk lunak: [analisis desain Loom](https://getdesign.md/loom/design-md): lembar putih besar bersudut bulat dengan satu biru.
- Keduanya dari kumpulan [awesome-design-md](https://github.com/VoltAgent/awesome-design-md).

Isi file ini ditulis sendiri untuk HariKu. HariKu tidak berafiliasi dengan Basecamp maupun Loom.

## Ide utama

HariKu adalah **buku pencatat kebiasaan**: satu lembar kertas di atas sampul biru, tab menu di tepinya, dan stabilo kuning.
Isi ditulis langsung di atas kertas, bukan dimasukkan ke dalam kartu.

## Warna

Semua warna ada di `frontend/src/gaya.css`. Semua latar dan tulisan berasal dari **satu keluarga biru** di kedua mode.

| Nama | Terang | Gelap | Tugas |
|---|---|---|---|
| `sampul` | `#dbe6f5` | `#121a2a` | Latar paling belakang, sidebar |
| `latar` | `#f7fafe` | `#1a2437` | Kertas halaman |
| `lembut` | `#e8f0fb` | `#27344d` | Isian, tombol biasa, baris yang disorot |
| `kartu` | `#ffffff` | `#202b41` | Kotak form dan pesan |
| `teks` | `#22304a` | `#e6ebf5` | Tulisan utama |
| `redup` | `#55637d` | `#a9b5cb` | Tulisan keterangan |
| `aksen` | `#2563b8` | `#8db8f5` | Hanya untuk yang bisa diklik |
| `stabilo` | `#ffdc74` | `#e9c46a` | Hanya untuk yang selesai dan kemajuan (EXP, poin menuju hadiah) |
| `menu-xxx` | 7 warna | versi muda | Hanya ikon menu, tidak pernah menjadi latar |

- Stabilo tetap kuning di kedua mode, dan tulisan di atasnya selalu gelap (`di-stabilo`).
- Mode gelap tidak memakai hitam murni. Kedalaman dibuat dengan warna yang makin terang, bukan bayangan.

## Huruf

- Satu font: **Hanken Grotesk** (offline).
- Judul halaman 30px, isi 16px, keterangan 14px. Angka memakai `tabular-nums` supaya lurus.
- Tekanan dibuat dengan ketebalan (400 ke 600), bukan dengan menambah ukuran huruf.

## Bentuk dan jarak

- Makin besar bendanya, makin bulat sudutnya: kotak centang 8px, tombol dan isian 12px, baris 16px, lembar halaman dan form 24px.
- Ujung stabilo bulat seperti spidol. Hari yang berurutan menyambung menjadi satu coretan.
- Baris dipisahkan dengan jarak dan warna saat disorot, bukan garis.
- Tombol dan menu minimal setinggi 44px supaya mudah ditekan di HP.

## Gerakan

Gerakan hanya muncul sebagai jawaban atas tindakan pengguna: kotak centang memantul, stabilo menyapu,
tab menu bergeser, tombol mengecil saat ditekan, halaman baru muncul lembut.
Semua gerakan mati jika pengguna mematikan animasi di Windows.

## Jangan

- Jangan membungkus setiap bagian dengan kartu.
- Jangan memakai stabilo untuk hiasan, tombol, atau judul.
- Jangan memberi latar cokelat, ungu, atau hijau pada halaman. Warna selain biru dan kuning hanya untuk ikon.
- Jangan menambah warna kedua untuk tombol.
- Jangan memakai gradasi warna, emoji, atau slogan.
