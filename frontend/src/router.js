import { createRouter, createWebHashHistory } from 'vue-router';
import { ambilPengguna } from './fungsi';
import Home from './Home.vue';
import Masuk from './contents/Masuk.vue';
import HariIni from './contents/HariIni.vue';
import Kebiasaan from './contents/Kebiasaan.vue';
import Kategori from './contents/Kategori.vue';
import Jadwal from './contents/Jadwal.vue';
import Hadiah from './contents/Hadiah.vue';
import Laporan from './contents/Laporan.vue';
import Tentang from './contents/Tentang.vue';

// Daftar halaman. Halaman di dalam "children" tampil di dalam Home.vue
// (yang sudah punya Sidebar, Navbar, MenuBawah, dan Footer).
const routes = [
    { path: '/masuk', name: 'Masuk', component: Masuk },
    {
        path: '/', component: Home,
        children: [
            { path: '', name: 'Hari Ini', component: HariIni },
            { path: 'kebiasaan', name: 'Kebiasaan', component: Kebiasaan },
            { path: 'kategori', name: 'Kategori', component: Kategori },
            { path: 'jadwal', name: 'Jadwal', component: Jadwal },
            { path: 'hadiah', name: 'Hadiah', component: Hadiah },
            { path: 'laporan', name: 'Laporan', component: Laporan },
            { path: 'tentang', name: 'Tentang', component: Tentang }
        ]
    }
];

// createWebHashHistory membuat alamat seperti index.html#/kebiasaan,
// supaya tetap bisa dibuka di NW.js (aplikasi desktop).
const router = createRouter({
    history: createWebHashHistory(),
    routes,
    // Setiap pindah halaman, mulai lagi dari paling atas
    scrollBehavior: () => ({ top: 0 })
});

// Dijalankan setiap kali pindah halaman.
// Jika belum login (localStorage kosong), paksa ke halaman Masuk.
router.beforeEach((to) => {
    if (to.name != 'Masuk' && ambilPengguna() == null) {
        return '/masuk';
    }
});

export default router;
