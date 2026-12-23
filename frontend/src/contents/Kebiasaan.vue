<template>
    <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1>Kebiasaan</h1>
            <p class="mt-1 text-redup">Mudah +10 EXP, sedang +20 EXP, sulit +30 EXP.</p>
        </div>
        <button type="button" class="tombol tombol-utama" @click="bukatambah"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah kebiasaan</button>
    </header>

    <section>
        <label class="sr-only" for="txtcari">Cari kebiasaan</label>
        <input id="txtcari" v-model="kataKunci" type="search" class="isian mb-4 sm:max-w-xs" placeholder="Cari kebiasaan" />
        <!-- Tabel dibuat oleh Tabulator di fungsi ambilData -->
        <div id="tabel-kebiasaan"></div>
    </section>

    <!-- Satu form untuk tambah dan edit. form.id kosong = tambah, form.id terisi = edit -->
    <dialog ref="kotakform" class="modal" aria-labelledby="judulform">
        <form class="space-y-4" @submit.prevent="simpandata">
            <h2 id="judulform" class="text-xl">{{ form.id == null ? 'Tambah kebiasaan' : 'Edit kebiasaan' }}</h2>
            <p v-if="pesan != ''" class="pesan-form" role="alert">{{ pesan }}</p>
            <div><label class="label" for="txtnama">Nama kebiasaan</label><input id="txtnama" v-model="form.nama" type="text" class="isian" maxlength="100" /></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="cbokategori">Kategori</label>
                    <select id="cbokategori" v-model="form.id_kategori" class="isian">
                        <option value="">Tanpa kategori</option>
                        <option v-for="c in dtkategori" :key="c.id_kategori" :value="c.id_kategori">{{ c.nama_kategori }}</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="cbotingkat">Tingkat</label>
                    <select id="cbotingkat" v-model="form.tingkat" class="isian">
                        <option value="mudah">Mudah</option>
                        <option value="sedang">Sedang</option>
                        <option value="sulit">Sulit</option>
                    </select>
                </div>
            </div>
            <div><label class="label" for="txtketerangan">Keterangan (boleh kosong)</label><input id="txtketerangan" v-model="form.keterangan" type="text" class="isian" maxlength="255" /></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="tombol" @click="kotakform.close()">Batal</button>
                <button type="submit" class="tombol tombol-utama" :disabled="proses">Simpan</button>
            </div>
        </form>
    </dialog>
</template>

<script setup>
    import { ref, watch, onMounted, onUnmounted } from 'vue';
    import { ambilPengguna, kirimData, pesanSukses, pesanGagal, tanya, bahasaTabel } from '../fungsi';

    let pengguna = ambilPengguna();
    let tablex = null;               // tempat menyimpan tabel Tabulator
    let dtkategori = ref([]);        // isi pilihan kategori di form
    let kataKunci = ref("");
    let pesan = ref("");             // pesan kesalahan di dalam form
    let proses = ref(false);         // true saat menunggu server
    let form = ref({});
    const kotakform = ref(null);     // menunjuk ke elemen <dialog ref="kotakform">

    // Mengambil data dari API lalu menampilkannya di tabel
    async function ambilData() {
        let hasil = await kirimData("getkebiasaan", { id_pengguna: pengguna.id_pengguna });
        if (hasil.kode != "01") {
            pesanGagal(hasil.status);
            return;
        }
        // Tabel hanya dibuat sekali. Setelah itu cukup isinya yang diganti (replaceData)
        if (tablex != null) {
            tablex.replaceData(hasil.data);
            return;
        }
        tablex = new Tabulator('#tabel-kebiasaan', {
            data: hasil.data,
            layout: 'fitColumns',
            responsiveLayout: 'hide', // kolom dengan angka responsive besar disembunyikan dulu di HP
            pagination: true,
            paginationSize: 10,
            locale: 'id',
            langs: bahasaTabel,
            placeholder: "Belum ada kebiasaan yang cocok",
            columns: [
                { title: "Kebiasaan", field: "nama_kebiasaan", minWidth: 150, widthGrow: 3, responsive: 0 },
                { title: "Kategori", field: "nama_kategori", minWidth: 120, responsive: 2, formatter: (item) => item.getValue() == null ? "-" : amankan(item.getValue()) },
                { title: "Tingkat", field: "tingkat", minWidth: 100, responsive: 1 },
                { title: "Keterangan", field: "keterangan", minWidth: 180, widthGrow: 2, responsive: 3 },
                {
                    title: "Operasi", field: "id_kebiasaan", headerSort: false, width: 112, responsive: 0,
                    formatter: (item) => {
                        let id = item.getValue();
                        return `<button type="button" class="tombol-ikon" data-id="${id}" onclick="filterdata(this)" aria-label="Edit" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="tombol-ikon" data-id="${id}" onclick="hapus(this)" aria-label="Hapus" title="Hapus"><i class="bi bi-trash"></i></button>`;
                    }
                }
            ]
        });
    }

    // Mengubah tanda < dan & supaya teks dari pengguna tidak dibaca sebagai kode HTML
    function amankan(teks) {
        return teks.replaceAll("&", "&amp;").replaceAll("<", "&lt;");
    }

    // Mengambil daftar kategori untuk pilihan di form
    async function ambilKategori() {
        let hasil = await kirimData("getkategori", { id_pengguna: pengguna.id_pengguna });
        dtkategori.value = hasil.data ?? [];
    }

    // Membuka form kosong untuk menambah data
    function bukatambah() {
        form.value = { id: null, nama: "", id_kategori: "", tingkat: "sedang", keterangan: "" };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Edit: ambil 1 data berdasarkan id, isi ke form, lalu buka form
    async function filterdata(el) {
        let hasil = await kirimData("get1kebiasaan", { id: el.dataset.id, id_pengguna: pengguna.id_pengguna });
        if (hasil.kode != "01") {
            pesanGagal(hasil.status);
            return;
        }
        let d = hasil.data[0];
        form.value = { id: d.id_kebiasaan, nama: d.nama_kebiasaan, id_kategori: d.id_kategori ?? "", tingkat: d.tingkat, keterangan: d.keterangan };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Simpan: menambah atau mengubah, tergantung form.id
    async function simpandata() {
        if (form.value.nama.trim() == "") {
            pesan.value = "Isi nama kebiasaan dulu.";
            return;
        }
        let alamat = form.value.id == null ? "addkebiasaan" : "updatekebiasaan";
        proses.value = true;
        // ...form.value menyalin semua isian form ke objek yang dikirim
        let hasil = await kirimData(alamat, { ...form.value, id_pengguna: pengguna.id_pengguna });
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
    async function hapus(el) {
        let id = el.dataset.id;
        if (await tanya("Hapus kebiasaan ini?", "Riwayat centangnya ikut terhapus dan tidak bisa dikembalikan.", "Hapus")) {
            let hasil = await kirimData("deletekebiasaan", { id: id, id_pengguna: pengguna.id_pengguna });
            if (hasil.kode == "01") {
                pesanSukses(hasil.status);
                ambilData();
            } else {
                pesanGagal(hasil.status);
            }
        }
    }

    // watch: setiap kata kunci berubah, tabel disaring. "like" = mengandung kata tersebut
    watch(kataKunci, (kata) => {
        if (tablex != null) {
            tablex.setFilter("nama_kebiasaan", "like", kata);
        }
    });

    onMounted(() => {
        // Tombol di dalam tabel memakai onclick HTML, jadi fungsinya harus ada di window
        window.filterdata = filterdata;
        window.hapus = hapus;
        ambilData();
        ambilKategori();
    });

    // Bersihkan saat pindah halaman supaya tidak tertukar dengan halaman lain
    onUnmounted(() => {
        delete window.filterdata;
        delete window.hapus;
    });
</script>
