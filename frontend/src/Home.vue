<template>
    <div class="flex min-h-dvh bg-latar md:bg-sampul">
        <Sidebar />
        <!-- Lembar kertas di atas sampul. min-w-0 supaya tabel lebar tidak mendorong halaman keluar layar -->
        <div class="flex min-w-0 flex-1 flex-col bg-latar md:my-3 md:mr-3 md:rounded-3xl">
            <Navbar />
            <!-- :key berubah setiap pindah halaman, jadi gerakan "halaman" dijalankan lagi.
                 pb-28 di HP memberi ruang supaya isi tidak tertutup menu bawah -->
            <main :key="route.path" class="halaman w-full max-w-6xl flex-1 px-4 pt-3 pb-28 sm:px-6 md:px-10 md:pt-9 md:pb-10">
                <!-- Halaman yang dipilih dari menu tampil di sini -->
                <RouterView />
            </main>
            <Footer />
        </div>
        <MenuBawah />
    </div>
</template>

<script setup>
    import { useRoute } from 'vue-router';
    import Navbar from './components/Navbar.vue';
    import Sidebar from './components/Sidebar.vue';
    import MenuBawah from './components/MenuBawah.vue';
    import Footer from './components/Footer.vue';

    const route = useRoute(); // berisi alamat halaman yang sedang dibuka
</script>
