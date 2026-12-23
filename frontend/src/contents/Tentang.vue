<template>
    <h1 class="mb-8">Tentang HariKu</h1>
    <div class="grid gap-x-16 gap-y-10 lg:grid-cols-2">
        <section>
            <h2 class="mb-3">Cara memakai</h2>
            <ol class="list-decimal space-y-2 pl-5">
                <li>Tulis kebiasaan yang ingin dibangun di halaman <b>Kebiasaan</b>.</li>
                <li>Centang di halaman <b>Hari Ini</b> untuk mendapat EXP dan poin.</li>
                <li>Setiap 100 EXP, level naik 1.</li>
                <li>Tukar poin dengan hadiah buatanmu sendiri di <b>Hadiah</b>.</li>
                <li>Lihat perkembanganmu setiap bulan di <b>Laporan</b>.</li>
            </ol>
        </section>

        <section>
            <h2 class="mb-3">Identitas</h2>
            <!-- dl/dt/dd = daftar pasangan judul dan isi -->
            <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-2">
                <dt class="text-redup">Nama</dt><dd>Hafidz Fatah Kamaluddin Jabbar</dd>
                <dt class="text-redup">Kelas</dt><dd>IF-B Semester 3</dd>
                <dt class="text-redup">Mata kuliah</dt><dd>Pemrograman Platform Desktop</dd>
                <dt class="text-redup">Dosen</dt><dd>Moh. Anshori Aris Widya, M.Kom</dd>
                <dt class="text-redup">Status API</dt><dd>{{ statusAPI }}</dd>
            </dl>
        </section>

        <blockquote class="rounded-3xl bg-lembut p-6 sm:p-8 lg:col-span-2">
            <p class="max-w-2xl text-xl leading-relaxed">"Amalan yang paling dicintai Allah adalah yang terus-menerus dikerjakan walaupun sedikit."</p>
            <p class="mt-2 text-sm text-redup">HR. Bukhari dan Muslim</p>
        </blockquote>
    </div>
</template>

<script setup>
    import { ref, onMounted } from 'vue';
    import { urlAPI } from '../fungsi';

    let statusAPI = ref("Memeriksa...");

    // Contoh fetch dengan method GET (materi teori 9)
    async function cekStatus() {
        try {
            let respon = await fetch(urlAPI + "cekstatus");
            let hasil = await respon.json();
            statusAPI.value = hasil.status;
        } catch (error) {
            statusAPI.value = "API tidak terhubung. Nyalakan backend Laravel dulu.";
        }
    }

    onMounted(() => {
        cekStatus();
    });
</script>
