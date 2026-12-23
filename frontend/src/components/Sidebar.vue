<template>
    <!-- Sampul buku dengan tab menu, hanya tampil di tablet dan desktop (md ke atas) -->
    <aside class="sticky top-0 hidden h-dvh shrink-0 flex-col overflow-x-hidden overflow-y-auto [scrollbar-width:none] py-4 pl-3 md:flex" :class="ciut ? 'w-[4.5rem]' : 'w-60'">
        <div class="mb-4 flex items-center pr-2" :class="ciut ? 'flex-col gap-2' : 'justify-between'">
            <RouterLink to="/" class="flex min-h-11 items-center gap-2.5 text-lg font-semibold tracking-tight" aria-label="HariKu, ke halaman Hari Ini">
                <img :src="'./favicon.svg'" width="30" height="30" alt="" />
                <span v-if="!ciut">HariKu</span>
            </RouterLink>
            <button type="button" class="tombol-ikon" @click="ubahCiut" :title="ciut ? 'Lebarkan menu' : 'Ciutkan menu'" :aria-label="ciut ? 'Lebarkan menu' : 'Ciutkan menu'">
                <i class="bi bi-layout-sidebar" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Kalender kecil dan sisa kebiasaan hari ini -->
        <div class="mb-5 flex items-center gap-3 pr-3">
            <div class="w-12 shrink-0 overflow-hidden rounded-xl bg-latar text-center">
                <p class="bg-teks text-xs leading-5 font-semibold text-latar">{{ daftarBulan[sekarang.getMonth()].substring(0, 3) }}</p>
                <p class="text-2xl leading-9 tabular-nums">{{ sekarang.getDate() }}</p>
            </div>
            <p v-if="!ciut" class="leading-snug">
                <span class="font-semibold">{{ daftarHari[sekarang.getDay()] }}</span><br />
                <span class="text-sm">{{ keterangan }}</span>
            </p>
        </div>

        <!-- Tab menu. Tinggi 1 menu = 2.75rem + jarak 0.25rem = 3rem,
             jadi latar tab aktif cukup digeser sejauh nomor menu x 3rem -->
        <nav class="relative space-y-1" aria-label="Menu utama">
            <div class="tab-aktif absolute top-0 right-0 left-0 h-11 transition-transform duration-300 ease-out" :style="{ transform: 'translateY(' + nomorAktif * 3 + 'rem)' }"></div>
            <RouterLink v-for="m in daftarMenu" :key="m.alamat" :to="m.alamat" :title="ciut ? m.nama : null" :aria-label="m.nama"
                class="group relative flex h-11 items-center gap-3 rounded-2xl px-3.5" :class="{ 'font-semibold': route.path == m.alamat }">
                <i class="bi text-lg transition-transform group-hover:scale-115" :class="[m.ikon, m.warna]" aria-hidden="true"></i>
                <span v-if="!ciut">{{ m.nama }}</span>
            </RouterLink>
        </nav>

        <!-- mt-auto mendorong bagian ini ke paling bawah -->
        <div class="mt-auto pt-5 pr-3">
            <RouterLink v-if="!ciut && jadwalBerikut != null" to="/jadwal" class="mb-3 block rounded-2xl bg-latar/60 p-3 text-sm leading-snug transition-colors hover:bg-latar">
                {{ jadwalBerikut.jam_mulai <= jamSekarang ? 'Sedang berlangsung' : 'Jadwal berikutnya' }}<br />
                <span class="font-semibold">{{ jadwalBerikut.jam_mulai }} {{ jadwalBerikut.kegiatan }}</span>
            </RouterLink>
            <Profil :ciut="ciut" />
        </div>
    </aside>
</template>

<script setup>
    import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
    import { useRoute } from 'vue-router';
    import { daftarMenu, daftarHari, daftarBulan, ambilPengguna, kirimData } from '../fungsi';
    import Profil from './Profil.vue';

    // route berisi alamat halaman yang sedang dibuka (dipakai untuk menandai tab aktif)
    const route = useRoute();
    // ciut = true berarti sidebar hanya menampilkan ikon. Pilihan terakhir dibaca dari localStorage
    let ciut = ref(localStorage.getItem("hariku_ciut") == "ya");

    // Nomor urut menu yang aktif: Hari Ini = 0, Kebiasaan = 1, dan seterusnya
    let nomorAktif = computed(() => daftarMenu.findIndex(m => m.alamat == route.path));

    let sekarang = ref(new Date());
    let dtkebiasaan = ref(null);   // null = data belum datang
    let dtjadwal = ref([]);

    // Jam sekarang dalam bentuk "08:05", sama seperti jam di database supaya bisa dibandingkan
    let jamSekarang = computed(() => String(sekarang.value.getHours()).padStart(2, "0") + ":" + String(sekarang.value.getMinutes()).padStart(2, "0"));

    // Tulisan di samping kalender, contoh "3 belum selesai"
    let keterangan = computed(() => {
        if (dtkebiasaan.value == null) return "";
        if (dtkebiasaan.value.length == 0) return "Belum ada kebiasaan";
        let sisa = dtkebiasaan.value.filter(k => k.selesai == 0).length;
        if (sisa == 0) return "Semua selesai";
        return sisa + " belum selesai";
    });

    // Jadwal pertama hari ini yang belum berakhir. Data dari server sudah urut menurut jam mulai
    let jadwalBerikut = computed(() => {
        for (let j of dtjadwal.value) {
            if (j.jam_selesai > jamSekarang.value) return j;
        }
        return null;
    });

    // Mengambil kebiasaan dan jadwal hari ini dari API
    async function ambilData() {
        let pengguna = ambilPengguna();
        if (pengguna == null) return; // sudah keluar, tidak ada yang perlu diambil
        sekarang.value = new Date();
        let hasil = await kirimData("gethariini", { id_pengguna: pengguna.id_pengguna });
        if (hasil.kode == "01") {
            dtkebiasaan.value = hasil.data.kebiasaan;
            dtjadwal.value = hasil.data.jadwal;
        }
    }

    // Membalik keadaan sidebar lalu menyimpannya
    function ubahCiut() {
        ciut.value = !ciut.value;
        localStorage.setItem("hariku_ciut", ciut.value ? "ya" : "tidak");
    }

    // watch: menjalankan ambilData setiap pindah halaman, supaya perubahan dari halaman lain ikut terlihat
    watch(() => route.path, ambilData);

    onMounted(() => {
        ambilData();
        window.addEventListener('poinberubah', ambilData);
    });
    onUnmounted(() => { window.removeEventListener('poinberubah', ambilData); });
</script>
