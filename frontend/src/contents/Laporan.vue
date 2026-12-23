<template>
    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1>Laporan</h1>
            <p class="mt-1 text-redup"><span class="font-semibold text-teks">{{ totalSelesai }} kebiasaan</span> selesai dalam <span class="font-semibold text-teks">{{ dtharian.length }} hari</span>.</p>
        </div>
        <div class="flex flex-wrap items-end gap-2">
            <div>
                <label class="sr-only" for="txtbulan">Bulan</label>
                <input id="txtbulan" v-model="bulan" type="month" class="isian" @change="ambilData" />
            </div>
            <button type="button" class="tombol" @click="cetakClient"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>PDF ringkas</button>
            <button type="button" class="tombol" @click="cetakServer"><i class="bi bi-cloud-download" aria-hidden="true"></i>PDF lengkap</button>
        </div>
    </header>

    <section>
        <h2 class="mb-3">Selesai per tanggal</h2>
        <div id="grafik" class="h-72"></div>
    </section>

    <section class="mt-10 max-w-4xl">
        <h2 class="mb-3">Selesai per kebiasaan</h2>
        <p v-if="dtkebiasaan.length == 0" class="text-redup">Belum ada kebiasaan.</p>
        <ul class="space-y-4">
            <li v-for="k in dtkebiasaan" :key="k.nama_kebiasaan" class="grid items-center gap-x-6 gap-y-2 sm:grid-cols-[16rem_1fr]">
                <span><span class="font-semibold">{{ k.nama_kebiasaan }}</span><br /><span class="text-sm text-redup">{{ k.nama_kategori ?? 'Tanpa kategori' }}, {{ k.tingkat }}</span></span>
                <!-- Coretan stabilo: makin sering selesai, makin panjang -->
                <span class="flex items-center gap-3">
                    <span class="h-6 rounded-full bg-stabilo transition-[width] duration-500" :style="{ width: panjang(k.jumlah) + '%' }"></span>
                    <span class="shrink-0 text-sm tabular-nums">{{ k.jumlah }} kali</span>
                </span>
            </li>
        </ul>
    </section>

    <!-- Isi PDF ringkas. Disembunyikan di layar, hanya diambil oleh html2pdf -->
    <div class="hidden">
        <div id="blokcetak" style="background: #ffffff; color: #000000; font-size: 13px;">
            <h2 style="text-align: center; font-size: 20px; margin-bottom: 12px;">Laporan Bulanan HariKu</h2>
            <p style="margin-bottom: 12px;">Nama: {{ pengguna.nama }}<br />Bulan: {{ bulan }}<br />Total selesai: {{ totalSelesai }} kebiasaan</p>
            <table class="tabelku">
                <tbody>
                    <tr class="warna"><td>No</td><td>Kebiasaan</td><td>Kategori</td><td>Tingkat</td><td>Selesai</td></tr>
                    <!-- (k, i): k = data, i = nomor urut mulai dari 0 -->
                    <tr v-for="(k, i) in dtkebiasaan" :key="i"><td>{{ i + 1 }}</td><td>{{ k.nama_kebiasaan }}</td><td>{{ k.nama_kategori ?? '-' }}</td><td>{{ k.tingkat }}</td><td>{{ k.jumlah }} kali</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bingkai tersembunyi tempat mengunduh PDF lengkap -->
    <iframe name="unduhan" title="Unduhan PDF" class="hidden"></iframe>
</template>

<script setup>
    import { ref, computed, onMounted } from 'vue';
    import { ambilPengguna, kirimData, bulanIni, urlAPI, pesanGagal } from '../fungsi';

    let pengguna = ambilPengguna();
    let bulan = ref(bulanIni());      // bulan yang dipilih, contoh "2026-12"
    let dtharian = ref([]);           // [{tanggal, jumlah}, ...]
    let dtkebiasaan = ref([]);        // [{nama_kebiasaan, jumlah, ...}, ...]

    // Menjumlahkan semua angka "jumlah" dengan perulangan for (materi teori 5)
    let totalSelesai = computed(() => {
        let total = 0;
        for (let h of dtharian.value) {
            total = total + h.jumlah;
        }
        return total;
    });

    // Panjang coretan dalam persen. Kebiasaan yang paling sering selesai = 80%, sisanya mengikuti
    function panjang(jumlah) {
        let terbanyak = 1; // mulai dari 1 supaya tidak membagi dengan 0
        for (let k of dtkebiasaan.value) {
            if (k.jumlah > terbanyak) terbanyak = k.jumlah;
        }
        return jumlah / terbanyak * 80;
    }

    // Mengambil laporan bulan yang dipilih, lalu menggambar grafiknya
    async function ambilData() {
        if (bulan.value == "") {
            bulan.value = bulanIni(); // jika bulan dikosongkan, kembali ke bulan sekarang
        }
        let hasil = await kirimData("getlaporan", { id_pengguna: pengguna.id_pengguna, bulan: bulan.value });
        if (hasil.kode == "01") {
            dtharian.value = hasil.data.harian;
            dtkebiasaan.value = hasil.data.kebiasaan;
            gambarGrafik();
        } else {
            pesanGagal(hasil.status);
        }
    }

    // Menggambar grafik kolom dengan Highcharts (materi teori 6: library JS)
    function gambarGrafik() {
        // Jika pengguna sudah pindah halaman, tempat grafiknya tidak ada lagi
        if (document.getElementById("grafik") == null) return;

        // Jumlah hari dalam bulan itu. new Date(tahun, bulan, 0) = tanggal terakhir bulan tersebut
        let tahun = parseInt(bulan.value.substring(0, 4));
        let bln = parseInt(bulan.value.substring(5, 7));
        let jumlahHari = new Date(tahun, bln, 0).getDate();

        // Siapkan label tanggal 1..akhir bulan dan nilainya (awalnya 0 semua)
        let label = [];
        let nilai = [];
        for (let i = 1; i <= jumlahHari; i++) {
            label.push(i);
            nilai.push(0);
        }
        // Isi nilai sesuai data dari database. "2026-12-05" -> tanggal 5 -> posisi ke-4 (index mulai 0)
        for (let h of dtharian.value) {
            let tgl = parseInt(h.tanggal.substring(8, 10));
            nilai[tgl - 1] = h.jumlah;
        }

        // var(--color-redup) mengambil warna dari gaya.css, jadi ikut berubah di mode gelap
        let tulisan = { color: "var(--color-redup)", fontSize: "13px" };
        Highcharts.chart('grafik', {
            chart: { type: 'column', backgroundColor: 'transparent', style: { fontFamily: 'inherit' } },
            title: { text: null },
            credits: { enabled: false },
            legend: { enabled: false },
            xAxis: { categories: label, title: { text: 'Tanggal', style: tulisan }, labels: { style: tulisan }, lineColor: "var(--color-redup)" },
            yAxis: { title: { text: null }, allowDecimals: false, labels: { style: tulisan }, gridLineColor: "var(--color-garis)" },
            plotOptions: { column: { borderWidth: 0, borderRadius: 6, pointPadding: 0.05, groupPadding: 0.08 } },
            tooltip: { headerFormat: 'Tanggal {point.key}<br>', pointFormat: '<b>{point.y}</b> kebiasaan selesai' },
            series: [{ name: 'Selesai', data: nilai, color: "#5b8fd6" }]
        });
    }

    // PDF Client: dibuat di browser dengan html2pdf (sama seperti cetakDinamis di praktikum)
    function cetakClient() {
        html2pdf().set({
            margin: 1,
            html2canvas: { scale: 2 },
            jsPDF: { unit: "cm", format: "a4", orientation: "P" }
        }).from(document.getElementById("blokcetak")).save("laporan_" + bulan.value + ".pdf");
    }

    // PDF Server: dibuat Laravel dengan mPDF, diunduh lewat window.open (sama seperti cetakOnline)
    // "unduhan" = nama iframe di atas. Tanpa nama itu, nw.exe membuka jendela baru yang kosong
    function cetakServer() {
        window.open(urlAPI + "laporan/cetak?id_pengguna=" + pengguna.id_pengguna + "&bulan=" + bulan.value, "unduhan");
    }

    onMounted(() => {
        ambilData();
    });
</script>

<style>
    /* Tabel di dalam PDF. Warna ditulis langsung supaya sama di mode terang dan gelap */
    .tabelku { width: 100%; border-collapse: collapse; }
    .tabelku td { border: 1px solid #000000; padding: 2px 6px 10px; }
    .tabelku .warna td { background: #2563b8; color: #ffffff; }
</style>
