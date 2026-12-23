// fungsi.js berisi fungsi-fungsi kecil yang dipakai di banyak halaman
// (sama seperti fungsi.js di praktikum yang berisi getZodiak, getShio, dll).

// Alamat dasar API Laravel. Semua halaman memakai variabel ini.
export const urlAPI = "http://localhost:8000/api/";

// ===================== SESI LOGIN (Offline Storage / localStorage) =====================
// Materi teori 7: localStorage menyimpan data di browser, tidak hilang walau aplikasi ditutup.

// Menyimpan data pengguna setelah berhasil masuk. Objek diubah jadi teks dengan JSON.stringify
export function simpanPengguna(pengguna) {
    localStorage.setItem("hariku_pengguna", JSON.stringify(pengguna));
}

// Mengambil data pengguna. Teks diubah lagi jadi objek dengan JSON.parse.
// Jika belum login, hasilnya null.
export function ambilPengguna() {
    let teks = localStorage.getItem("hariku_pengguna");
    if (teks == null) {
        return null;
    }
    return JSON.parse(teks);
}

// Menghapus data pengguna (dipakai saat keluar / logout)
export function hapusPengguna() {
    localStorage.removeItem("hariku_pengguna");
}

// ===================== CLIENT HANDLER (fetch ke API) =====================
// Materi teori 9: mengirim data ke API dengan method POST dalam bentuk JSON.
// Contoh: let hasil = await kirimData("getkebiasaan", {id_pengguna: 1});
export async function kirimData(alamat, data) {
    try {
        let respon = await fetch(urlAPI + alamat, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });
        if (!respon.ok) throw new Error(`HTTP error! Status: ${respon.status}`);
        return await respon.json();
    } catch (error) {
        console.error("Gagal menghubungi server:", error);
        // Balasan tiruan supaya halaman tetap bisa menampilkan pesan gagal
        return { kode: "00", status: "Server tidak merespons. Pastikan backend Laravel dan MySQL sudah dinyalakan." };
    }
}

// ===================== PESAN (SweetAlert2) =====================

// Pesan kecil di pojok yang hilang sendiri, dipakai saat proses berhasil
export function pesanSukses(teks) {
    window.Swal.fire({ toast: true, position: "top-end", icon: "success", title: teks, timer: 2200, showConfirmButton: false });
}

// Pesan di tengah layar, dipakai saat proses gagal
export function pesanGagal(teks) {
    window.Swal.fire({ icon: "error", title: "Belum berhasil", text: teks, confirmButtonText: "Tutup" });
}

// Pertanyaan sebelum melakukan sesuatu. Hasilnya true jika pengguna menekan tombol setuju.
// Contoh: if (await tanya("Hapus?", "Data akan hilang", "Hapus")) { ... }
export async function tanya(judul, teks, tombol) {
    let hasil = await window.Swal.fire({
        title: judul, text: teks, icon: "question",
        showCancelButton: true, confirmButtonText: tombol, cancelButtonText: "Batal", reverseButtons: true
    });
    return hasil.isConfirmed;
}

// ===================== TEMA TERANG / GELAP =====================

// Membaca pilihan tema. Jika belum pernah memilih, pakai "terang".
export function ambilTema() {
    return localStorage.getItem("hariku_tema") ?? "terang";
}

// Memasang tema: class "dark" di <html> mengganti semua warna di gaya.css
export function pakaiTema(tema) {
    document.documentElement.classList.toggle("dark", tema == "gelap");
}

// Mengganti tema, lalu menyimpannya supaya tetap sama saat aplikasi dibuka lagi
export function gantiTema() {
    let baru = "gelap";
    if (ambilTema() == "gelap") {
        baru = "terang";
    }
    localStorage.setItem("hariku_tema", baru);
    pakaiTema(baru);
    window.dispatchEvent(new Event('temaberubah')); // beri tahu tombol tema
}

// ===================== TABEL =====================

// Tombol halaman Tabulator: memakai simbol supaya muat di HP, keterangannya bahasa Indonesia
export const bahasaTabel = {
    id: { pagination: { first: "«", prev: "‹", next: "›", last: "»", first_title: "Halaman awal", prev_title: "Halaman sebelumnya", next_title: "Halaman berikutnya", last_title: "Halaman akhir", page_title: "Buka halaman" } }
};

// ===================== MENU =====================

// Daftar menu, dipakai bersama oleh Sidebar (desktop) dan MenuBawah (HP).
// ikon = nama ikon Bootstrap Icons
// warna = warna ikonnya, diambil dari --color-menu-xxx di gaya.css
export const daftarMenu = [
    { alamat: "/", nama: "Hari Ini", ikon: "bi-sun", warna: "text-menu-biru" },
    { alamat: "/kebiasaan", nama: "Kebiasaan", ikon: "bi-check2-square", warna: "text-menu-ungu" },
    { alamat: "/jadwal", nama: "Jadwal", ikon: "bi-calendar-week", warna: "text-menu-hijau" },
    { alamat: "/hadiah", nama: "Hadiah", ikon: "bi-gift", warna: "text-menu-jingga" },
    { alamat: "/kategori", nama: "Kategori", ikon: "bi-tags", warna: "text-menu-mawar" },
    { alamat: "/laporan", nama: "Laporan", ikon: "bi-bar-chart", warna: "text-menu-toska" },
    { alamat: "/tentang", nama: "Tentang", ikon: "bi-info-circle", warna: "text-menu-abu" }
];

// ===================== PERHITUNGAN LEVEL =====================

// Level naik setiap 100 EXP. Math.floor membulatkan ke bawah.
// Contoh: 0-99 EXP = level 1, 100-199 = level 2, 1450 = level 15.
export function hitungLevel(exp) {
    return Math.floor(exp / 100) + 1;
}

// Sisa EXP di level sekarang (0 sampai 99), dipakai untuk panjang bar
export function sisaExp(exp) {
    return exp % 100;
}

// EXP dan poin per tingkat kesulitan (harus sama dengan fungsi hitungHadiah di Laravel)
export function hadiahTingkat(tingkat) {
    if (tingkat == "mudah") return "+10 EXP, +5 poin";
    if (tingkat == "sulit") return "+30 EXP, +15 poin";
    return "+20 EXP, +10 poin";
}

// ===================== TANGGAL =====================

export const daftarHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
export const daftarBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

// Contoh hasil: "Sabtu, 19 Desember 2026"
export function tanggalHariIni() {
    let d = new Date();
    return daftarHari[d.getDay()] + ", " + d.getDate() + " " + daftarBulan[d.getMonth()] + " " + d.getFullYear();
}

// Contoh hasil: "2026-12". padStart(2, "0") mengubah 9 menjadi "09"
export function bulanIni() {
    let d = new Date();
    return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0");
}

// Mengubah Date menjadi teks seperti di database, contoh "2026-12-05"
export function teksTanggal(d) {
    return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-" + String(d.getDate()).padStart(2, "0");
}
