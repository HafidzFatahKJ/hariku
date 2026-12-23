<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Utama;

// Semua alamat diawali /api, contoh: http://localhost:8000/api/cekstatus
// GET  = dibuka langsung di browser, POST = dikirim dari Vue dengan fetch + JSON.

Route::get("cekstatus", [Utama::class, "statusAPI"]);

// Akun
Route::post("daftar", [Utama::class, "daftar"]);
Route::post("masuk", [Utama::class, "masuk"]);
Route::post("get1pengguna", [Utama::class, "get1Pengguna"]);

// Halaman Hari Ini
Route::post("gethariini", [Utama::class, "getHariIni"]);

// Kategori
Route::post("getkategori", [Utama::class, "getKategori"]);
Route::post("addkategori", [Utama::class, "addKategori"]);
Route::post("get1kategori", [Utama::class, "get1Kategori"]);
Route::post("updatekategori", [Utama::class, "updateKategori"]);
Route::post("deletekategori", [Utama::class, "deleteKategori"]);

// Kebiasaan
Route::post("getkebiasaan", [Utama::class, "getKebiasaan"]);
Route::post("addkebiasaan", [Utama::class, "addKebiasaan"]);
Route::post("get1kebiasaan", [Utama::class, "get1Kebiasaan"]);
Route::post("updatekebiasaan", [Utama::class, "updateKebiasaan"]);
Route::post("deletekebiasaan", [Utama::class, "deleteKebiasaan"]);
Route::post("selesaikebiasaan", [Utama::class, "selesaiKebiasaan"]);
Route::post("batalkebiasaan", [Utama::class, "batalKebiasaan"]);

// Jadwal
Route::post("getjadwal", [Utama::class, "getJadwal"]);
Route::post("addjadwal", [Utama::class, "addJadwal"]);
Route::post("get1jadwal", [Utama::class, "get1Jadwal"]);
Route::post("updatejadwal", [Utama::class, "updateJadwal"]);
Route::post("deletejadwal", [Utama::class, "deleteJadwal"]);

// Hadiah
Route::post("gethadiah", [Utama::class, "getHadiah"]);
Route::post("addhadiah", [Utama::class, "addHadiah"]);
Route::post("get1hadiah", [Utama::class, "get1Hadiah"]);
Route::post("updatehadiah", [Utama::class, "updateHadiah"]);
Route::post("deletehadiah", [Utama::class, "deleteHadiah"]);
Route::post("tukarhadiah", [Utama::class, "tukarHadiah"]);

// Laporan
Route::post("getlaporan", [Utama::class, "getLaporan"]);
Route::get("laporan/cetak", [Utama::class, "cetakLaporan"]);
