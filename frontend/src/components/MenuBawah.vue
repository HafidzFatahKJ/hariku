<template>
    <!-- Menu bawah, hanya tampil di HP (md:hidden = hilang di layar sedang ke atas) -->
    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 rounded-t-3xl bg-sampul pb-[env(safe-area-inset-bottom)] md:hidden" aria-label="Menu bawah">
        <RouterLink v-for="m in menuUtama" :key="m.alamat" :to="m.alamat" class="flex min-h-16 flex-col items-center justify-center gap-0.5 text-xs font-semibold"
            :class="route.path == m.alamat ? 'text-teks' : 'text-redup'">
            <!-- Ikon menu aktif diberi latar kertas -->
            <i class="bi rounded-full px-4 text-xl transition-colors" :class="[m.ikon, m.warna, route.path == m.alamat ? 'bg-latar' : '']" aria-hidden="true"></i>{{ m.nama }}
        </RouterLink>
        <button type="button" class="flex min-h-16 flex-col items-center justify-center gap-0.5 text-xs font-semibold" :class="diLainnya ? 'text-teks' : 'text-redup'" @click="kotaklain.showModal()">
            <i class="bi bi-three-dots rounded-full px-4 text-xl transition-colors" :class="{ 'bg-latar': diLainnya }" aria-hidden="true"></i>Lainnya
        </button>
    </nav>

    <!-- Kotak "Lainnya" berisi menu yang jarang dipakai -->
    <dialog ref="kotaklain" class="modal" aria-label="Menu lainnya" @click.self="kotaklain.close()">
        <RouterLink v-for="m in menuLain" :key="m.alamat" :to="m.alamat" class="flex min-h-13 items-center gap-3 rounded-xl px-3 font-semibold hover:bg-lembut" @click="kotaklain.close()">
            <i class="bi text-xl" :class="[m.ikon, m.warna]" aria-hidden="true"></i>{{ m.nama }}
        </RouterLink>
        <button type="button" class="tombol mt-3 w-full" @click="kotaklain.close()">Tutup</button>
    </dialog>
</template>

<script setup>
    import { ref, computed } from 'vue';
    import { useRoute } from 'vue-router';
    import { daftarMenu } from '../fungsi';

    const route = useRoute();
    const kotaklain = ref(null); // menunjuk ke elemen <dialog ref="kotaklain">

    // slice memotong array: 4 menu pertama tampil langsung, sisanya masuk ke "Lainnya"
    const menuUtama = daftarMenu.slice(0, 4);
    const menuLain = daftarMenu.slice(4);

    // true jika halaman yang dibuka ada di dalam kelompok "Lainnya"
    let diLainnya = computed(() => menuLain.some(m => m.alamat == route.path));
</script>
