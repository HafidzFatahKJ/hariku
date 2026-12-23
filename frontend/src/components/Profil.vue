<template>
    <!-- Level, poin, tombol tema, dan tombol keluar.
         Dipakai dua kali: di Navbar (HP) dan di bawah Sidebar (desktop) -->
    <div class="flex flex-wrap items-center gap-x-2 text-sm">
        <div v-if="!ciut" class="flex items-center gap-x-3 font-semibold tabular-nums">
            <div :title="sisaExp(pengguna.exp) + ' dari 100 EXP'">
                Level {{ hitungLevel(pengguna.exp) }}
                <!-- Bar EXP menuju level berikutnya -->
                <div class="mt-1 h-1.5 w-14 overflow-hidden rounded-full bg-jalur"><div class="h-full rounded-full bg-stabilo transition-[width] duration-500" :style="{ width: sisaExp(pengguna.exp) + '%' }"></div></div>
            </div>
            <span>{{ pengguna.poin }} poin</span>
        </div>
        <div class="-mr-2 ml-auto flex" :class="ciut ? 'flex-col' : ''">
            <button type="button" class="tombol-ikon" @click="gantiTema" :title="tema == 'gelap' ? 'Mode terang' : 'Mode gelap'" :aria-label="tema == 'gelap' ? 'Pakai mode terang' : 'Pakai mode gelap'">
                <i class="bi" :class="tema == 'gelap' ? 'bi-sun' : 'bi-moon'" aria-hidden="true"></i>
            </button>
            <button type="button" class="tombol-ikon" @click="keluar" aria-label="Keluar" title="Keluar">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</template>

<script setup>
    import { ref, onMounted, onUnmounted } from 'vue';
    import { useRouter } from 'vue-router';
    import { ambilPengguna, hapusPengguna, hitungLevel, sisaExp, ambilTema, gantiTema, tanya } from '../fungsi';

    // props: data kiriman dari komponen induk. ciut = true jika sidebar sedang diciutkan
    defineProps({ ciut: Boolean });

    const router = useRouter();
    // Data pengguna diambil dari localStorage (disimpan saat login)
    let pengguna = ref(ambilPengguna() ?? { nama: '', exp: 0, poin: 0 });
    let tema = ref(ambilTema());

    // Halaman lain mengirim event "poinberubah" setelah EXP/poin berubah,
    // lalu fungsi ini membaca ulang localStorage supaya angkanya ikut berubah.
    function perbarui() {
        pengguna.value = ambilPengguna() ?? pengguna.value;
    }

    // Komponen ini tampil di dua tempat, jadi ikon tema keduanya disamakan lewat event "temaberubah"
    function perbaruiTema() {
        tema.value = ambilTema();
    }

    // Keluar: hapus sesi di localStorage lalu kembali ke halaman Masuk
    async function keluar() {
        if (await tanya("Keluar dari HariKu?", "Kamu bisa masuk lagi kapan saja.", "Keluar")) {
            hapusPengguna();
            router.push('/masuk');
        }
    }

    onMounted(() => {
        window.addEventListener('poinberubah', perbarui);
        window.addEventListener('temaberubah', perbaruiTema);
    });
    onUnmounted(() => {
        window.removeEventListener('poinberubah', perbarui);
        window.removeEventListener('temaberubah', perbaruiTema);
    });
</script>
