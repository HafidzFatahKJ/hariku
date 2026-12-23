import { createApp } from 'vue';
import '@fontsource-variable/hanken-grotesk'; // font tulisan
import './gaya.css';                             // Tailwind CSS dan warna HariKu
import App from './App.vue';
import router from './router';
import { ambilTema, pakaiTema } from './fungsi';

// Pasang mode terang/gelap sebelum halaman tampil, supaya layar tidak berkedip
pakaiTema(ambilTema());

const app = createApp(App);
app.use(router);
app.mount('#app');
