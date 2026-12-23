<template>
    <header class="mb-7">
        <h1>{{ tanggalHariIni() }}</h1>
        <p v-if="!memuat && dtkebiasaan.length > 0" class="mt-1 text-redup">{{ jumlahSelesai }} dari {{ dtkebiasaan.length }} kebiasaan selesai</p>
    </header>

    <!-- Di layar lebar: tabel di kiri, jadwal di kanan. Selain itu jadwal turun ke bawah tabel -->
    <div class="grid gap-10 xl:grid-cols-[minmax(0,1fr)_16rem] xl:gap-14">

        <!-- Kerangka selama data dimuat -->
        <div v-if="memuat" class="space-y-2"><div v-for="i in 6" :key="i" class="h-14 animate-pulse rounded-2xl bg-lembut"></div></div>

        <div v-else-if="dtkebiasaan.length == 0">
            <p class="mb-4">Tabel ini masih kosong. Mulai dari satu kebiasaan yang paling ringan.</p>
            <RouterLink to="/kebiasaan" class="tombol tombol-utama">Tambah kebiasaan</RouterLink>
        </div>

        <!-- Tabel minggu: baris = kebiasaan, kolom = 7 hari terakhir -->
        <table v-else class="w-full self-start md:-ml-3 md:w-[calc(100%+0.75rem)] border-separate border-spacing-0">
            <thead>
                <tr class="text-xs text-redup sm:text-sm">
                    <th class="pb-2 text-left font-normal md:pl-3">Kebiasaan</th>
                    <th v-for="h in tujuhHari" :key="h.tanggal" class="pb-2 text-center font-normal" :class="h.tanggal == hariIni ? 'w-14 font-semibold text-teks sm:w-20' : 'w-5 sm:w-11'">
                        <!-- Di HP hanya huruf pertama (S, M, ...) supaya muat -->
                        <span v-if="h.tanggal == hariIni">Hari ini</span>
                        <span v-else><span class="sm:hidden" aria-hidden="true">{{ h.nama.substring(0, 1) }}</span><span class="sr-only sm:not-sr-only">{{ h.nama.substring(0, 3) }}</span></span>
                    </th>
                </tr>
            </thead>
            <tbody>
                <!-- Seluruh baris bisa diklik. Klik pada kotak centang ikut diteruskan ke baris ini -->
                <tr v-for="k in dtkebiasaan" :key="k.id_kebiasaan" class="group cursor-pointer" @click="centang(k)">
                    <td class="rounded-l-2xl py-2.5 pr-3 transition-colors group-hover:bg-lembut md:pl-3">
                        <span class="stabilo font-semibold" :class="{ 'stabilo-penuh': k.selesai > 0 }">{{ k.nama_kebiasaan }}</span>
                        <span class="mt-0.5 block text-sm text-redup">{{ k.nama_kategori ?? 'Tanpa kategori' }}<span class="hidden lg:inline">, {{ hadiahTingkat(k.tingkat) }}</span></span>
                    </td>
                    <td v-for="(h, i) in tujuhHari" :key="h.tanggal" class="p-0 text-center transition-colors last:rounded-r-2xl group-hover:bg-lembut">
                        <!-- Kolom hari ini: kotak yang bisa dicentang -->
                        <button v-if="h.tanggal == hariIni" type="button" class="flex h-12 w-full items-center justify-center" :aria-pressed="k.selesai > 0" :aria-label="k.nama_kebiasaan + ', hari ini'">
                            <span class="flex size-7 items-center justify-center rounded-lg border-2 border-aksen transition-colors group-active:scale-90" :class="k.selesai > 0 ? 'pantul bg-aksen text-di-aksen' : 'group-hover:bg-aksen-muda'">
                                <i v-if="k.selesai > 0" class="bi bi-check-lg" aria-hidden="true"></i>
                            </span>
                        </button>
                        <!-- Hari sebelumnya: stabilo jika selesai, titik jika tidak. i = nomor kolom -->
                        <span v-else-if="sudahSelesai(k.id_kebiasaan, h.tanggal)" class="flex h-7 items-center justify-center bg-stabilo text-di-stabilo" :class="ujungStabilo(k.id_kebiasaan, i)"><i class="bi bi-check" aria-hidden="true"></i><span class="sr-only">Selesai</span></span>
                        <span v-else><span class="mx-auto block size-1.5 rounded-full bg-jalur" aria-hidden="true"></span><span class="sr-only">Tidak</span></span>
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="text-sm text-redup tabular-nums">
                    <th class="pt-2.5 text-left font-normal md:pl-3">Jumlah selesai</th>
                    <td v-for="h in tujuhHari" :key="h.tanggal" class="pt-2.5 text-center" :class="{ 'font-semibold text-teks': h.tanggal == hariIni }">{{ h.jumlah }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Jadwal hari ini -->
        <section>
            <div class="flex items-baseline justify-between gap-3 pb-2 text-sm">
                <h2 class="text-sm">Jadwal hari ini</h2>
                <RouterLink to="/jadwal" class="text-aksen underline underline-offset-2">Seminggu</RouterLink>
            </div>
            <p v-if="!memuat && dtjadwal.length == 0" class="py-3 text-redup">Tidak ada jadwal hari ini.</p>
            <ul>
                <li v-for="j in dtjadwal" :key="j.id_jadwal" class="mb-2 rounded-2xl bg-lembut p-4">
                    <span class="text-sm text-redup tabular-nums">{{ j.jam_mulai }} sampai {{ j.jam_selesai }}</span>
                    <span class="block font-semibold">{{ j.kegiatan }}</span>
                    <span class="block text-sm text-redup">{{ j.tempat }}</span>
                </li>
            </ul>
        </section>
    </div>
</template>

<script setup>
    import { ref, computed, onMounted } from 'vue';
    import { ambilPengguna, simpanPengguna, kirimData, hitungLevel, hadiahTingkat, tanggalHariIni, teksTanggal, daftarHari, pesanSukses, pesanGagal } from '../fungsi';

    let pengguna = ref(ambilPengguna());
    let dtkebiasaan = ref([]);
    let dtjadwal = ref([]);
    let dtcatatan = ref([]);     // semua centang 7 hari terakhir: [{id_kebiasaan, tanggal}, ...]
    let tujuhHari = ref([]);     // kolom tabel: [{tanggal, nama, jumlah}, ...]
    let hariIni = teksTanggal(new Date()); // contoh "2026-12-05", untuk mengenali kolom hari ini
    let memuat = ref(true);      // true selama data pertama belum datang

    // computed: nilai yang dihitung ulang otomatis setiap data berubah
    // filter: mengambil kebiasaan yang kolom "selesai"-nya lebih dari 0
    let jumlahSelesai = computed(() => dtkebiasaan.value.filter(k => k.selesai > 0).length);

    // Menyusun 7 kolom tabel dengan perulangan for (materi teori 5)
    function susunTujuhHari() {
        let hasil = [];
        // i = 6 berarti 6 hari yang lalu, i = 0 berarti hari ini
        for (let i = 6; i >= 0; i--) {
            let d = new Date();
            d.setDate(d.getDate() - i);
            let tanggal = teksTanggal(d);
            // Hitung berapa centang yang tanggalnya sama dengan kolom ini
            let jumlah = dtcatatan.value.filter(c => c.tanggal == tanggal).length;
            hasil.push({ tanggal: tanggal, nama: daftarHari[d.getDay()], jumlah: jumlah });
        }
        tujuhHari.value = hasil;
    }

    // true jika kebiasaan ini punya centang pada tanggal tersebut.
    // some: memeriksa apakah ada minimal 1 data yang cocok
    function sudahSelesai(idKebiasaan, tanggal) {
        return dtcatatan.value.some(c => c.id_kebiasaan == idKebiasaan && c.tanggal == tanggal);
    }

    // Membulatkan ujung coretan stabilo. Hari yang berurutan tidak dibulatkan, jadi terlihat menyambung.
    // i = nomor kolom. Kolom 0 paling kiri, kolom 5 = kemarin (kolom 6 = hari ini berisi kotak centang)
    function ujungStabilo(idKebiasaan, i) {
        let bentuk = "";
        if (i == 0 || !sudahSelesai(idKebiasaan, tujuhHari.value[i - 1].tanggal)) {
            bentuk = "rounded-l-full";
        }
        if (i == 5 || !sudahSelesai(idKebiasaan, tujuhHari.value[i + 1].tanggal)) {
            bentuk = bentuk + " rounded-r-full";
        } else {
            bentuk = bentuk + " -mr-px"; // menutup celah tipis antar kolom
        }
        return bentuk;
    }

    // Mengambil kebiasaan, jadwal, dan centang 7 hari terakhir dari API
    async function ambilData() {
        let hasil = await kirimData("gethariini", { id_pengguna: pengguna.value.id_pengguna });
        memuat.value = false;
        if (hasil.kode == "01") {
            dtkebiasaan.value = hasil.data.kebiasaan;
            dtjadwal.value = hasil.data.jadwal;
            dtcatatan.value = hasil.data.catatan;
            susunTujuhHari();
        } else {
            pesanGagal(hasil.status);
        }
    }

    // Klik kebiasaan: jika belum selesai -> centang, jika sudah -> batalkan
    async function centang(k) {
        let alamat = "selesaikebiasaan";
        if (k.selesai > 0) {
            alamat = "batalkebiasaan";
        }
        let levelLama = hitungLevel(pengguna.value.exp);

        // Tunggu balasan dari server dulu, baru tampilan diperbarui
        let hasil = await kirimData(alamat, { id: k.id_kebiasaan, id_pengguna: pengguna.value.id_pengguna });
        if (hasil.kode == "01") {
            // Simpan EXP dan poin terbaru, lalu beri tahu Sidebar dan Navbar supaya ikut diperbarui
            simpanPengguna(hasil.data[0]);
            pengguna.value = hasil.data[0];
            window.dispatchEvent(new Event('poinberubah'));

            // Bandingkan level sebelum dan sesudah untuk mengetahui apakah naik level
            let levelBaru = hitungLevel(pengguna.value.exp);
            if (levelBaru > levelLama) {
                window.Swal.fire({ icon: "success", title: "Naik ke level " + levelBaru, text: "Kebiasaan kecilmu mulai terkumpul.", confirmButtonText: "Lanjut" });
            } else {
                pesanSukses(hasil.status);
            }
            ambilData();
        } else {
            pesanGagal(hasil.status);
        }
    }

    // onMounted: dijalankan sekali saat halaman pertama kali tampil
    onMounted(() => {
        ambilData();
    });
</script>
