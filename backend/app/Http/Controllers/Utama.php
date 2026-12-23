<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Mdata;
use \Mpdf\Mpdf as PDF;

// Controller Utama: menerima request dari Vue, memanggil Mdata, lalu membalas JSON.
// Format balasan selalu: kode "01" = berhasil, kode "00" = gagal, status = pesan, data = isi.
class Utama extends Controller
{
    // Mengecek apakah API sudah berjalan (dibuka di browser: localhost:8000/api/cekstatus)
    public function statusAPI()
    {
        $respon = ["kode" => "01", "status" => "API HariKu berjalan dengan baik"];
        return response()->json($respon, 200);
    }

    // Menentukan hadiah dari tingkat kesulitan kebiasaan (materi switch-case).
    // Hasilnya array: [EXP, poin]
    private function hitungHadiah($tingkat)
    {
        switch ($tingkat) {
            case "mudah":
                return [10, 5];
            case "sulit":
                return [30, 15];
            default: // "sedang"
                return [20, 10];
        }
    }

    // ============================ PEMERIKSAAN ISIAN ============================
    // Form Vue sudah memeriksa isian, tetapi API juga harus memeriksa sendiri,
    // karena API bisa dipanggil tanpa lewat form. Hasil "" berarti isian sudah benar.

    // Memeriksa nama: tidak boleh kosong dan tidak boleh lebih panjang dari kolom di database
    private function cekNama($nama, $maksimal)
    {
        // trim membuang spasi di awal dan akhir, jadi isian spasi saja dianggap kosong
        if (trim($nama ?? "") == "") {
            return "Nama wajib diisi";
        }
        // mb_strlen menghitung jumlah huruf
        if (mb_strlen($nama) > $maksimal) {
            return "Nama maksimal " . $maksimal . " huruf";
        }
        return "";
    }

    // Memeriksa isian jadwal: nama kegiatan, lalu urutan jamnya
    private function cekJadwal($kegiatan, $jamMulai, $jamSelesai)
    {
        $pesan = $this->cekNama($kegiatan, 100);
        if ($pesan != "") {
            return $pesan;
        }
        if ($jamMulai == "" || $jamSelesai == "") {
            return "Jam mulai dan jam selesai wajib diisi";
        }
        // Jam ditulis "08:00", jadi bisa dibandingkan langsung sebagai teks
        if ($jamSelesai <= $jamMulai) {
            return "Jam selesai harus setelah jam mulai";
        }
        return "";
    }

    // Memeriksa isian hadiah: nama, lalu harganya. Harga minus akan menambah poin saat ditukar
    private function cekHadiah($nama, $harga)
    {
        $pesan = $this->cekNama($nama, 100);
        if ($pesan != "") {
            return $pesan;
        }
        if (!is_numeric($harga) || $harga < 1 || $harga > 1000000) {
            return "Harga harus 1 sampai 1000000 poin";
        }
        return "";
    }

    // ============================ AKUN ============================

    public function daftar(Request $xyz)
    {
        $mx = new Mdata();
        $nama = $xyz->input("nama");
        $email = $xyz->input("email");
        $password = $xyz->input("password");

        // Cek isian kosong
        if ($nama == "" || $email == "" || $password == "") {
            return response()->json(["kode" => "00", "status" => "Nama, email, dan password wajib diisi"], 200);
        }
        // Cek panjang nama, sesuai kolom nama di database (50 huruf)
        if ($this->cekNama($nama, 50) != "") {
            return response()->json(["kode" => "00", "status" => $this->cekNama($nama, 50)], 200);
        }
        // Cek panjang password minimal 6 karakter
        if (strlen($password) < 6) {
            return response()->json(["kode" => "00", "status" => "Password minimal 6 karakter"], 200);
        }
        // Cek email sudah dipakai atau belum
        if (count($mx->cariEmail($email)) > 0) {
            return response()->json(["kode" => "00", "status" => "Email sudah terdaftar"], 200);
        }

        // Hash::make mengacak password supaya tidak tersimpan sebagai teks asli di database
        $proses = $mx->tambahPengguna($nama, $email, Hash::make($password));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Pendaftaran berhasil, silakan masuk"];
        } else {
            $respon = ["kode" => "00", "status" => "Pendaftaran gagal"];
        }
        return response()->json($respon, 200);
    }

    // Login: mencari akun lewat email, lalu mencocokkan password
    public function masuk(Request $xyz)
    {
        $mx = new Mdata();
        $email = $xyz->input("email");
        $password = $xyz->input("password");
        $dt = $mx->cariEmail($email);

        // Hash::check membandingkan password yang diketik dengan hash di database
        if (count($dt) > 0 && Hash::check($password, $dt[0]->password)) {
            $respon = ["kode" => "01", "status" => "Selamat datang, " . $dt[0]->nama, "data" => $mx->satuPengguna($dt[0]->id_pengguna)];
        } else {
            $respon = ["kode" => "00", "status" => "Email atau password salah"];
        }
        return response()->json($respon, 200);
    }

    // Mengambil data pengguna terbaru (EXP dan poin) untuk ditampilkan di Profil (level dan poin)
    public function get1Pengguna(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->satuPengguna($xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Data Pengguna Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Data Pengguna Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    // ============================ HARI INI ============================

    // Data halaman Hari Ini: kebiasaan, jadwal, dan centang 7 hari terakhir
    public function getHariIni(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
        $hariIni = $namaHari[date("w")]; // date("w") = 0 (Minggu) sampai 6 (Sabtu)

        $respon = [
            "kode" => "01",
            "status" => "Data Hari Ini",
            "data" => [
                "kebiasaan" => $mx->dataKebiasaan($idPengguna, date("Y-m-d")),
                "jadwal" => $mx->jadwalHari($idPengguna, $hariIni),
                // strtotime("-6 days") = 6 hari yang lalu, jadi total 7 hari bersama hari ini
                "catatan" => $mx->catatanMinggu($idPengguna, date("Y-m-d", strtotime("-6 days"))),
            ],
        ];
        return response()->json($respon, 200);
    }

    // ============================ KATEGORI ============================

    public function getKategori(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataKategori($xyz->input("id_pengguna"));
        $respon = ["kode" => "01", "status" => "Data Kategori", "data" => $dt];
        return response()->json($respon, 200);
    }

    // Menerima isian form dari Vue, lalu menambah kategori baru
    public function addKategori(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekNama($xyz->input("nama"), 50);
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->tambahKategori($xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("warna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kategori Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    // Mengirim 1 kategori ke Vue untuk mengisi form edit
    public function get1Kategori(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Kategori($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Kategori Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    // Menerima isian form edit, lalu menyimpan perubahan kategori
    public function updateKategori(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekNama($xyz->input("nama"), 50);
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->editKategori($xyz->input("id"), $xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("warna"));
        // DB::update mengembalikan jumlah baris yang berubah. 0 berarti tidak ada perubahan.
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Kategori Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    // Menghapus kategori berdasarkan id yang dikirim Vue
    public function deleteKategori(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusKategori($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kategori Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // ============================ KEBIASAAN ============================

    public function getKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataKebiasaan($xyz->input("id_pengguna"), date("Y-m-d"));
        $respon = ["kode" => "01", "status" => "Data Kebiasaan", "data" => $dt];
        return response()->json($respon, 200);
    }

    // Menerima isian form dari Vue, lalu menambah kebiasaan baru
    public function addKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekNama($xyz->input("nama"), 100);
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->tambahKebiasaan(
            $xyz->input("id_pengguna"),
            $xyz->input("id_kategori") ?: null, // "" (tidak memilih kategori) disimpan sebagai NULL
            $xyz->input("nama"),
            $xyz->input("tingkat"),
            $xyz->input("keterangan")
        );
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kebiasaan Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    // Mengirim 1 kebiasaan ke Vue untuk mengisi form edit
    public function get1Kebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Kebiasaan($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Kebiasaan Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    // Menerima isian form edit, lalu menyimpan perubahan kebiasaan
    public function updateKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekNama($xyz->input("nama"), 100);
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        // Tingkat tidak boleh diganti saat kebiasaan sudah dicentang hari ini.
        // Kalau boleh, EXP yang ditarik saat batal bisa berbeda dari EXP yang sudah diberikan.
        $lama = $mx->filter1Kebiasaan($xyz->input("id"), $xyz->input("id_pengguna"));
        $sudahCentang = count($mx->cekCatatan($xyz->input("id"), date("Y-m-d"))) > 0;
        if (count($lama) > 0 && $sudahCentang && $lama[0]->tingkat != $xyz->input("tingkat")) {
            return response()->json(["kode" => "00", "status" => "Batalkan centang hari ini dulu sebelum mengganti tingkat"], 200);
        }
        $proses = $mx->editKebiasaan(
            $xyz->input("id"),
            $xyz->input("id_pengguna"),
            $xyz->input("id_kategori") ?: null,
            $xyz->input("nama"),
            $xyz->input("tingkat"),
            $xyz->input("keterangan")
        );
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Kebiasaan Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    // Menghapus kebiasaan berdasarkan id yang dikirim Vue
    public function deleteKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusKebiasaan($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kebiasaan Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // Mencentang kebiasaan "selesai" untuk hari ini, lalu memberi EXP dan poin
    public function selesaiKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $id = $xyz->input("id");
        $idPengguna = $xyz->input("id_pengguna");
        $hariIni = date("Y-m-d");

        // 1. Pastikan kebiasaan ini memang milik pengguna tersebut
        $kebiasaan = $mx->filter1Kebiasaan($id, $idPengguna);
        if (count($kebiasaan) == 0) {
            return response()->json(["kode" => "00", "status" => "Kebiasaan Tidak Ditemukan"], 200);
        }
        // 2. Satu kebiasaan hanya boleh dicentang sekali sehari
        if (count($mx->cekCatatan($id, $hariIni)) > 0) {
            return response()->json(["kode" => "00", "status" => "Kebiasaan ini sudah selesai hari ini"], 200);
        }
        // 3. Simpan catatan, lalu tambahkan poin sesuai tingkat kesulitan
        $mx->tambahCatatan($id, $idPengguna, $hariIni);
        $hadiah = $this->hitungHadiah($kebiasaan[0]->tingkat);
        $mx->ubahPoin($idPengguna, $hadiah[0], $hadiah[1]);

        $respon = [
            "kode" => "01",
            "status" => "+" . $hadiah[0] . " EXP, +" . $hadiah[1] . " poin",
            "data" => $mx->satuPengguna($idPengguna), // data terbaru untuk Profil (level dan poin)
        ];
        return response()->json($respon, 200);
    }

    // Membatalkan centang hari ini, poinnya ditarik kembali
    public function batalKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $id = $xyz->input("id");
        $idPengguna = $xyz->input("id_pengguna");

        $kebiasaan = $mx->filter1Kebiasaan($id, $idPengguna);
        if (count($kebiasaan) == 0) {
            return response()->json(["kode" => "00", "status" => "Kebiasaan Tidak Ditemukan"], 200);
        }
        $proses = $mx->hapusCatatan($id, date("Y-m-d"));
        if ($proses == "1") {
            $hadiah = $this->hitungHadiah($kebiasaan[0]->tingkat);
            $mx->ubahPoin($idPengguna, -$hadiah[0], -$hadiah[1]); // angka minus = dikurangi
            $respon = ["kode" => "01", "status" => "Centang dibatalkan", "data" => $mx->satuPengguna($idPengguna)];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan ini belum dicentang hari ini"];
        }
        return response()->json($respon, 200);
    }

    // ============================ JADWAL ============================

    public function getJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataJadwal($xyz->input("id_pengguna"));
        $respon = ["kode" => "01", "status" => "Data Jadwal", "data" => $dt];
        return response()->json($respon, 200);
    }

    // Menerima isian form dari Vue, lalu menambah jadwal baru
    public function addJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekJadwal($xyz->input("kegiatan"), $xyz->input("jam_mulai"), $xyz->input("jam_selesai"));
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->tambahJadwal($xyz->input("id_pengguna"), $xyz->input("kegiatan"), $xyz->input("hari"),
            $xyz->input("jam_mulai"), $xyz->input("jam_selesai"), $xyz->input("tempat"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Jadwal Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    // Mengirim 1 jadwal ke Vue untuk mengisi form edit
    public function get1Jadwal(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Jadwal($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Jadwal Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    // Menerima isian form edit, lalu menyimpan perubahan jadwal
    public function updateJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekJadwal($xyz->input("kegiatan"), $xyz->input("jam_mulai"), $xyz->input("jam_selesai"));
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->editJadwal($xyz->input("id"), $xyz->input("id_pengguna"), $xyz->input("kegiatan"), $xyz->input("hari"),
            $xyz->input("jam_mulai"), $xyz->input("jam_selesai"), $xyz->input("tempat"));
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Jadwal Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    // Menghapus jadwal berdasarkan id yang dikirim Vue
    public function deleteJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusJadwal($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Jadwal Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // ============================ HADIAH ============================

    public function getHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataHadiah($xyz->input("id_pengguna"));
        $respon = ["kode" => "01", "status" => "Data Hadiah", "data" => $dt];
        return response()->json($respon, 200);
    }

    // Menerima isian form dari Vue, lalu menambah hadiah baru
    public function addHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekHadiah($xyz->input("nama"), $xyz->input("harga"));
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->tambahHadiah($xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("harga"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Hadiah Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    // Mengirim 1 hadiah ke Vue untuk mengisi form edit
    public function get1Hadiah(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Hadiah($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Hadiah Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    // Menerima isian form edit, lalu menyimpan perubahan hadiah
    public function updateHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $pesan = $this->cekHadiah($xyz->input("nama"), $xyz->input("harga"));
        if ($pesan != "") {
            return response()->json(["kode" => "00", "status" => $pesan], 200);
        }
        $proses = $mx->editHadiah($xyz->input("id"), $xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("harga"));
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Hadiah Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    // Menghapus hadiah berdasarkan id yang dikirim Vue
    public function deleteHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusHadiah($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Hadiah Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // Menukar poin dengan hadiah
    public function tukarHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $hadiah = $mx->filter1Hadiah($xyz->input("id"), $idPengguna);
        $pengguna = $mx->satuPengguna($idPengguna);

        if (count($hadiah) == 0 || count($pengguna) == 0) {
            return response()->json(["kode" => "00", "status" => "Hadiah Tidak Ditemukan"], 200);
        }
        // Poin harus cukup untuk membayar harga hadiah
        if ($pengguna[0]->poin < $hadiah[0]->harga) {
            return response()->json(["kode" => "00", "status" => "Poin belum cukup"], 200);
        }
        $mx->ubahPoin($idPengguna, 0, -$hadiah[0]->harga);
        $respon = ["kode" => "01", "status" => $hadiah[0]->nama_hadiah . " berhasil ditukar", "data" => $mx->satuPengguna($idPengguna)];
        return response()->json($respon, 200);
    }

    // ============================ LAPORAN ============================

    public function getLaporan(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $bulan = $xyz->input("bulan"); // contoh "2026-12"
        $respon = [
            "kode" => "01",
            "status" => "Laporan Bulanan",
            "data" => [
                "harian" => $mx->laporanHarian($idPengguna, $bulan),
                "kebiasaan" => $mx->laporanKebiasaan($idPengguna, $bulan),
            ],
        ];
        return response()->json($respon, 200);
    }

    // Membuat PDF di server dengan mPDF (sama seperti cetakPelanggan di praktikum 13).
    // Dibuka dari Vue: localhost:8000/api/laporan/cetak?id_pengguna=1&bulan=2026-12
    public function cetakLaporan(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $bulan = $xyz->input("bulan");
        $pengguna = $mx->satuPengguna($idPengguna);
        if (count($pengguna) == 0) {
            return response()->json(["kode" => "00", "status" => "Pengguna Tidak Ditemukan"], 200);
        }

        $mpdf = new PDF(["mode" => "utf-8", "format" => "A4", "orientation" => "P", "tempDir" => storage_path("app/mpdf")]);
        $mpdf->setFooter("hal {PAGENO}");
        $mpdf->SetAuthor("HariKu");
        $mpdf->WriteHTML(view("cetaklaporan", [
            "pengguna" => $pengguna[0],
            "bulan" => $bulan,
            "dtkebiasaan" => $mx->laporanKebiasaan($idPengguna, $bulan),
            "dtharian" => $mx->laporanHarian($idPengguna, $bulan),
        ]));
        $mpdf->Output("Laporan_HariKu_" . $bulan . ".pdf", "D"); // "D" = langsung diunduh
        exit; // PDF sudah terkirim. Berhenti di sini supaya Laravel tidak mengirim balasan kedua
    }
}
