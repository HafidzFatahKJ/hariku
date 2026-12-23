<template>
    <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1>Hadiah</h1>
            <p class="mt-1 text-redup">Kamu punya <span class="font-semibold text-teks">{{ pengguna.poin }} poin</span> untuk ditukar.</p>
        </div>
        <button type="button" class="tombol tombol-utama" @click="bukatambah"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah hadiah</button>
    </header>

    <p v-if="!memuat && dthadiah.length == 0">Belum ada hadiah. Tambahkan sesuatu yang membuatmu semangat.</p>

    <!-- Satu baris untuk setiap hadiah -->
    <ul class="-mx-3 max-w-4xl space-y-1">
        <li v-for="h in dthadiah" :key="h.id_hadiah" class="flex flex-wrap items-center gap-x-6 gap-y-3 rounded-2xl px-3 py-3.5 transition-colors hover:bg-lembut">
            <div class="min-w-52 flex-1">
                <p class="flex justify-between gap-3"><span class="font-semibold">{{ h.nama_hadiah }}</span><span class="text-redup tabular-nums">{{ h.harga }} poin</span></p>
                <!-- Bar menuju harga hadiah -->
                <div class="mt-2.5 h-3 overflow-hidden rounded-full bg-jalur"><div class="h-full rounded-full bg-stabilo transition-[width] duration-500" :style="{ width: persen(h) + '%' }"></div></div>
            </div>
            <div class="flex items-center">
                <button v-if="pengguna.poin >= h.harga" type="button" class="tombol tombol-utama w-32" @click="tukar(h)">Tukar</button>
                <span v-else class="w-32 text-center text-sm text-redup">Kurang {{ h.harga - pengguna.poin }} poin</span>
                <button type="button" class="tombol-ikon ml-2" @click="filterdata(h.id_hadiah)" :aria-label="'Edit ' + h.nama_hadiah" title="Edit"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                <button type="button" class="tombol-ikon" @click="hapus(h)" :aria-label="'Hapus ' + h.nama_hadiah" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
            </div>
        </li>
    </ul>

    <!-- Satu form untuk tambah dan edit -->
    <dialog ref="kotakform" class="modal" aria-labelledby="judulform">
        <form class="space-y-4" @submit.prevent="simpandata" novalidate>
            <h2 id="judulform" class="text-xl">{{ form.id == null ? 'Tambah hadiah' : 'Edit hadiah' }}</h2>
            <p v-if="pesan != ''" class="pesan-form" role="alert">{{ pesan }}</p>
            <div><label class="label" for="txtnama">Nama hadiah</label><input id="txtnama" v-model="form.nama" type="text" class="isian" maxlength="100" /></div>
            <div><label class="label" for="txtharga">Harga (poin)</label><input id="txtharga" v-model="form.harga" type="number" min="1" max="1000000" class="isian" /></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="tombol" @click="kotakform.close()">Batal</button>
                <button type="submit" class="tombol tombol-utama" :disabled="proses">Simpan</button>
            </div>
        </form>
    </dialog>
</template>

<script setup>
    import { ref, onMounted } from 'vue';
    import { ambilPengguna, simpanPengguna, kirimData, pesanSukses, pesanGagal, tanya } from '../fungsi';

    let pengguna = ref(ambilPengguna());
    let dthadiah = ref([]);
    let memuat = ref(true);
    let pesan = ref("");
    let proses = ref(false);
    let form = ref({});
    const kotakform = ref(null);

    // Mengambil daftar hadiah dari API
    async function ambilData() {
        let hasil = await kirimData("gethadiah", { id_pengguna: pengguna.value.id_pengguna });
        memuat.value = false;
        if (hasil.kode == "01") {
            dthadiah.value = hasil.data;
        } else {
            pesanGagal(hasil.status);
        }
    }

    // Persen poin yang sudah terkumpul. Math.min menjaga supaya tidak lebih dari 100
    function persen(h) {
        return Math.min(pengguna.value.poin / h.harga * 100, 100);
    }

    // Membuka form kosong untuk menambah hadiah
    function bukatambah() {
        form.value = { id: null, nama: "", harga: "" };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Edit: ambil 1 data, isi ke form, lalu buka form
    async function filterdata(id) {
        let hasil = await kirimData("get1hadiah", { id: id, id_pengguna: pengguna.value.id_pengguna });
        if (hasil.kode != "01") {
            pesanGagal(hasil.status);
            return;
        }
        let d = hasil.data[0];
        form.value = { id: d.id_hadiah, nama: d.nama_hadiah, harga: d.harga };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Simpan: menambah atau mengubah, tergantung form.id
    async function simpandata() {
        let harga = parseInt(form.value.harga); // parseInt: teks "60" menjadi angka 60
        // isNaN = "is Not a Number", benar jika harga kosong atau bukan angka
        if (form.value.nama.trim() == "" || isNaN(harga) || harga < 1 || harga > 1000000) {
            pesan.value = "Isi nama dan harga 1 sampai 1000000 poin.";
            return;
        }
        proses.value = true;
        let hasil = await kirimData(form.value.id == null ? "addhadiah" : "updatehadiah",
            { id: form.value.id, nama: form.value.nama, harga: harga, id_pengguna: pengguna.value.id_pengguna });
        proses.value = false;
        if (hasil.kode == "01") {
            kotakform.value.close();
            pesanSukses(hasil.status);
            ambilData();
        } else {
            pesan.value = hasil.status;
        }
    }

    // Tombol Hapus: tanya dulu, baru hapus
    async function hapus(h) {
        if (await tanya("Hapus hadiah ini?", h.nama_hadiah + " akan dihapus dan tidak bisa dikembalikan.", "Hapus")) {
            let hasil = await kirimData("deletehadiah", { id: h.id_hadiah, id_pengguna: pengguna.value.id_pengguna });
            if (hasil.kode == "01") {
                pesanSukses(hasil.status);
                ambilData();
            } else {
                pesanGagal(hasil.status);
            }
        }
    }

    // Menukar poin dengan hadiah, setelah dikonfirmasi
    async function tukar(h) {
        if (await tanya("Tukar " + h.harga + " poin?", "Kamu akan mendapat: " + h.nama_hadiah + ".", "Tukar")) {
            let hasil = await kirimData("tukarhadiah", { id: h.id_hadiah, id_pengguna: pengguna.value.id_pengguna });
            if (hasil.kode == "01") {
                // Simpan poin terbaru dan beri tahu Navbar
                simpanPengguna(hasil.data[0]);
                pengguna.value = hasil.data[0];
                window.dispatchEvent(new Event('poinberubah'));
                pesanSukses(hasil.status);
            } else {
                pesanGagal(hasil.status);
            }
        }
    }

    onMounted(() => {
        ambilData();
    });
</script>
