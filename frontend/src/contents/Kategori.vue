<template>
    <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1>Kategori</h1>
            <p class="mt-1 text-redup">Kelompokkan kebiasaan dengan nama dan warna.</p>
        </div>
        <button type="button" class="tombol tombol-utama" @click="bukatambah"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah kategori</button>
    </header>

    <section class="max-w-3xl">
        <div id="tabel-kategori"></div>
    </section>

    <!-- Satu form untuk tambah dan edit -->
    <dialog ref="kotakform" class="modal" aria-labelledby="judulform">
        <form class="space-y-4" @submit.prevent="simpandata">
            <h2 id="judulform" class="text-xl">{{ form.id == null ? 'Tambah kategori' : 'Edit kategori' }}</h2>
            <p v-if="pesan != ''" class="pesan-form" role="alert">{{ pesan }}</p>
            <div><label class="label" for="txtnama">Nama kategori</label><input id="txtnama" v-model="form.nama" type="text" class="isian" maxlength="50" /></div>
            <div><label class="label" for="txtwarna">Warna</label><input id="txtwarna" v-model="form.warna" type="color" class="isian w-24 p-1.5" /></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="tombol" @click="kotakform.close()">Batal</button>
                <button type="submit" class="tombol tombol-utama" :disabled="proses">Simpan</button>
            </div>
        </form>
    </dialog>
</template>

<script setup>
    import { ref, onMounted, onUnmounted } from 'vue';
    import { ambilPengguna, kirimData, pesanSukses, pesanGagal, tanya, bahasaTabel } from '../fungsi';

    let pengguna = ambilPengguna();
    let tablex = null;
    let pesan = ref("");
    let proses = ref(false);
    let form = ref({});
    const kotakform = ref(null);

    // Mengambil data dari API lalu menampilkannya di tabel Tabulator
    async function ambilData() {
        let hasil = await kirimData("getkategori", { id_pengguna: pengguna.id_pengguna });
        if (hasil.kode != "01") {
            pesanGagal(hasil.status);
            return;
        }
        if (tablex != null) {
            tablex.replaceData(hasil.data);
            return;
        }
        tablex = new Tabulator('#tabel-kategori', {
            data: hasil.data,
            layout: 'fitColumns',
            pagination: true,
            paginationSize: 10,
            locale: 'id',
            langs: bahasaTabel,
            placeholder: "Belum ada kategori",
            columns: [
                {
                    title: "Warna", field: "warna", width: 90, headerSort: false,
                    // Membuat kotak kecil, lalu mewarnainya sesuai kode warna dari database
                    formatter: (item) => {
                        let kotak = document.createElement("span");
                        kotak.className = "size-6 rounded-full";
                        kotak.style.background = item.getValue();
                        return kotak;
                    }
                },
                { title: "Nama kategori", field: "nama_kategori", minWidth: 120 },
                {
                    title: "Operasi", field: "id_kategori", headerSort: false, width: 112,
                    formatter: (item) => {
                        let id = item.getValue();
                        return `<button type="button" class="tombol-ikon" data-id="${id}" onclick="filterdata(this)" aria-label="Edit" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="tombol-ikon" data-id="${id}" onclick="hapus(this)" aria-label="Hapus" title="Hapus"><i class="bi bi-trash"></i></button>`;
                    }
                }
            ]
        });
    }

    // Membuka form kosong untuk menambah data
    function bukatambah() {
        form.value = { id: null, nama: "", warna: "#059669" };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Edit: ambil 1 data, isi ke form, lalu buka form
    async function filterdata(el) {
        let hasil = await kirimData("get1kategori", { id: el.dataset.id, id_pengguna: pengguna.id_pengguna });
        if (hasil.kode != "01") {
            pesanGagal(hasil.status);
            return;
        }
        let d = hasil.data[0];
        form.value = { id: d.id_kategori, nama: d.nama_kategori, warna: d.warna };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Simpan: menambah atau mengubah, tergantung form.id
    async function simpandata() {
        if (form.value.nama.trim() == "") {
            pesan.value = "Isi nama kategori dulu.";
            return;
        }
        let alamat = form.value.id == null ? "addkategori" : "updatekategori";
        proses.value = true;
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
        if (await tanya("Hapus kategori ini?", "Kebiasaan di dalamnya tetap ada, tetapi menjadi tanpa kategori.", "Hapus")) {
            let hasil = await kirimData("deletekategori", { id: id, id_pengguna: pengguna.id_pengguna });
            if (hasil.kode == "01") {
                pesanSukses(hasil.status);
                ambilData();
            } else {
                pesanGagal(hasil.status);
            }
        }
    }

    onMounted(() => {
        // Tombol di dalam tabel memakai onclick HTML, jadi fungsinya harus ada di window
        window.filterdata = filterdata;
        window.hapus = hapus;
        ambilData();
    });

    onUnmounted(() => {
        delete window.filterdata;
        delete window.hapus;
    });
</script>
