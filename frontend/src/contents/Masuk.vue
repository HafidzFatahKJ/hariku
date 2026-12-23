<template>
    <!-- Halaman Masuk: satu lembar kertas di atas sampul buku -->
    <main class="flex min-h-dvh items-center justify-center bg-sampul p-4">
        <div class="halaman w-full max-w-md">
            <!-- Tab nama aplikasi yang menyambung ke kertas di bawahnya -->
            <p class="ml-8 inline-flex items-center gap-2.5 rounded-t-2xl bg-latar px-5 pt-3 pb-2 text-lg font-semibold tracking-tight">
                <img :src="'./favicon.svg'" width="28" height="28" alt="" />HariKu
            </p>

            <!-- @submit.prevent: tombol Enter juga mengirim form, tanpa memuat ulang halaman -->
            <form class="space-y-4 rounded-3xl bg-latar p-6 sm:p-10" @submit.prevent="modeDaftar ? daftar() : masuk()">
                <div>
                    <h1>{{ modeDaftar ? 'Buat akun' : 'Masuk' }}</h1>
                    <p class="mt-1 text-redup">{{ modeDaftar ? 'Mulai catat kebiasaanmu.' : 'Lanjutkan kebiasaanmu hari ini.' }}</p>
                </div>

                <p v-if="pesan != ''" class="pesan-form" role="alert">{{ pesan }}</p>

                <!-- Isian nama hanya muncul saat mendaftar -->
                <div v-if="modeDaftar"><label class="label" for="txtnama">Nama</label><input id="txtnama" v-model="form.nama" type="text" class="isian" autocomplete="name" maxlength="50" /></div>
                <div><label class="label" for="txtemail">Email</label><input id="txtemail" v-model="form.email" type="email" class="isian" autocomplete="email" /></div>
                <div>
                    <label class="label" for="txtpassword">Password</label>
                    <input id="txtpassword" v-model="form.password" type="password" class="isian" :autocomplete="modeDaftar ? 'new-password' : 'current-password'" />
                    <p v-if="modeDaftar" class="mt-1.5 text-sm text-redup">Minimal 6 karakter.</p>
                </div>

                <button type="submit" class="tombol tombol-utama w-full" :disabled="proses">{{ proses ? 'Sebentar...' : (modeDaftar ? 'Buat akun' : 'Masuk') }}</button>
                <p class="text-center text-sm text-redup">
                    {{ modeDaftar ? 'Sudah punya akun?' : 'Belum punya akun?' }}
                    <button type="button" class="min-h-11 px-1 font-semibold text-aksen underline underline-offset-4" @click="gantiMode">{{ modeDaftar ? 'Masuk' : 'Buat akun' }}</button>
                </p>
            </form>
        </div>
    </main>
</template>

<script setup>
    import { ref } from 'vue';
    import { useRouter } from 'vue-router';
    import { kirimData, simpanPengguna, pesanSukses } from '../fungsi';

    const router = useRouter();
    let modeDaftar = ref(false);  // false = form Masuk, true = form Buat akun
    let proses = ref(false);      // true saat menunggu balasan server (tombol dimatikan)
    let pesan = ref("");          // pesan kesalahan di atas form
    // v-model menghubungkan setiap isian dengan objek ini secara otomatis
    let form = ref({ nama: "", email: "", password: "" });

    // Berpindah antara form Masuk dan Buat akun
    function gantiMode() {
        modeDaftar.value = !modeDaftar.value;
        pesan.value = "";
    }

    // Tombol Masuk: kirim email dan password ke API, lalu simpan data pengguna
    async function masuk() {
        // Cek isian kosong sebelum menghubungi server
        if (form.value.email == "" || form.value.password == "") {
            pesan.value = "Isi email dan password dulu.";
            return;
        }
        proses.value = true;
        let hasil = await kirimData("masuk", { email: form.value.email, password: form.value.password });
        proses.value = false;
        if (hasil.kode == "01") {
            // Simpan data pengguna ke localStorage, lalu pindah ke halaman Hari Ini
            simpanPengguna(hasil.data[0]);
            router.push('/');
        } else {
            pesan.value = hasil.status;
        }
    }

    // Tombol Buat akun: kirim data akun baru ke API
    async function daftar() {
        if (form.value.nama == "" || form.value.email == "" || form.value.password == "") {
            pesan.value = "Isi nama, email, dan password dulu.";
            return;
        }
        proses.value = true;
        let hasil = await kirimData("daftar", form.value);
        proses.value = false;
        if (hasil.kode == "01") {
            pesanSukses(hasil.status);
            gantiMode(); // kembali ke form Masuk, email sudah terisi
        } else {
            pesan.value = hasil.status;
        }
    }
</script>
