<template>
    <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1>Jadwal mingguan</h1>
            <p class="mt-1 text-redup">Klik kegiatan untuk mengubah atau menghapusnya.</p>
        </div>
        <button type="button" class="tombol tombol-utama" @click="bukatambah(hariPilihan)"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah jadwal</button>
    </header>

    <!-- Pilihan hari, hanya di HP dan tablet. substring(0, 3) mengambil 3 huruf pertama: "Senin" -> "Sen" -->
    <div class="mb-4 grid grid-cols-7 gap-1 rounded-2xl bg-lembut p-1 xl:hidden">
        <button v-for="h in hariMinggu" :key="h" type="button" :aria-pressed="h == hariPilihan" :aria-label="h" @click="hariPilihan = h"
            class="min-h-11 rounded-xl text-sm font-semibold transition active:scale-95" :class="h == hariPilihan ? 'bg-aksen text-di-aksen' : 'text-redup hover:bg-aksen-muda'">{{ h.substring(0, 3) }}</button>
    </div>

    <!-- Layar lebar: 7 kolom Senin-Minggu. Layar kecil: hanya hari yang dipilih -->
    <div class="-mx-2 grid gap-1 xl:grid-cols-7">
        <!-- Kolom hari ini diberi latar lembut -->
        <section v-for="h in hariMinggu" :key="h" class="rounded-2xl p-2 xl:block xl:min-h-80" :class="[h == hariPilihan ? '' : 'hidden', h == hariIni ? 'xl:bg-lembut' : '']">
            <h2 class="mb-2 px-2 py-1">{{ h }}<span v-if="h == hariIni" class="sr-only"> (hari ini)</span></h2>
            <div class="space-y-2">
                <button v-for="j in jadwalPada(h)" :key="j.id_jadwal" type="button" @click="filterdata(j.id_jadwal)"
                    class="block w-full rounded-xl p-3 text-left transition hover:bg-aksen-muda hover:text-aksen-teks active:scale-[.97]" :class="h == hariIni ? 'bg-lembut xl:bg-latar' : 'bg-lembut'">
                    <span class="text-sm text-aksen tabular-nums">{{ j.jam_mulai }} - {{ j.jam_selesai }}</span>
                    <span class="mt-0.5 block font-semibold break-words xl:text-sm">{{ j.kegiatan }}</span>
                    <span class="block text-sm text-redup">{{ j.tempat }}</span>
                </button>
                <button type="button" class="tombol-ikon h-11 w-full" :aria-label="'Tambah jadwal ' + h" @click="bukatambah(h)">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                </button>
            </div>
        </section>
    </div>

    <!-- Satu form untuk tambah dan edit -->
    <dialog ref="kotakform" class="modal" aria-labelledby="judulform">
        <form class="space-y-4" @submit.prevent="simpandata">
            <h2 id="judulform" class="text-xl">{{ form.id == null ? 'Tambah jadwal' : 'Edit jadwal' }}</h2>
            <p v-if="pesan != ''" class="pesan-form" role="alert">{{ pesan }}</p>
            <div><label class="label" for="txtkegiatan">Kegiatan</label><input id="txtkegiatan" v-model="form.kegiatan" type="text" class="isian" maxlength="100" /></div>
            <div>
                <label class="label" for="cbohari">Hari</label>
                <select id="cbohari" v-model="form.hari" class="isian"><option v-for="h in hariMinggu" :key="h" :value="h">{{ h }}</option></select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label" for="txtmulai">Jam mulai</label><input id="txtmulai" v-model="form.jam_mulai" type="time" class="isian" /></div>
                <div><label class="label" for="txtselesai">Jam selesai</label><input id="txtselesai" v-model="form.jam_selesai" type="time" class="isian" /></div>
            </div>
            <div><label class="label" for="txttempat">Tempat (boleh kosong)</label><input id="txttempat" v-model="form.tempat" type="text" class="isian" maxlength="100" /></div>
            <div class="flex gap-2 pt-2">
                <!-- Tombol Hapus hanya ada saat mengedit. mr-auto mendorongnya ke kiri -->
                <button v-if="form.id != null" type="button" class="tombol tombol-bahaya mr-auto" @click="hapus">Hapus</button>
                <button type="button" class="tombol ml-auto" @click="kotakform.close()">Batal</button>
                <button type="submit" class="tombol tombol-utama" :disabled="proses">Simpan</button>
            </div>
        </form>
    </dialog>
</template>

<script setup>
    import { ref, onMounted } from 'vue';
    import { ambilPengguna, kirimData, daftarHari, pesanSukses, pesanGagal, tanya } from '../fungsi';

    let pengguna = ambilPengguna();
    const hariMinggu = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
    const hariIni = daftarHari[new Date().getDay()]; // nama hari sekarang
    let hariPilihan = ref(hariIni);                  // hari yang tampil di HP
    let dtjadwal = ref([]);
    let pesan = ref("");
    let proses = ref(false);
    let form = ref({});
    const kotakform = ref(null);

    // Mengambil semua jadwal dari API
    async function ambilData() {
        let hasil = await kirimData("getjadwal", { id_pengguna: pengguna.id_pengguna });
        if (hasil.kode == "01") {
            dtjadwal.value = hasil.data;
        } else {
            pesanGagal(hasil.status);
        }
    }

    // Mengambil jadwal pada satu hari saja. Urutan jamnya sudah diatur oleh SQL (ORDER BY)
    function jadwalPada(hari) {
        return dtjadwal.value.filter(j => j.hari == hari);
    }

    // Membuka form kosong, harinya langsung terisi sesuai kolom yang diklik
    function bukatambah(hari) {
        form.value = { id: null, kegiatan: "", hari: hari, jam_mulai: "08:00", jam_selesai: "09:00", tempat: "" };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Klik kegiatan: ambil 1 data, isi ke form, lalu buka form
    async function filterdata(id) {
        let hasil = await kirimData("get1jadwal", { id: id, id_pengguna: pengguna.id_pengguna });
        if (hasil.kode != "01") {
            pesanGagal(hasil.status);
            return;
        }
        let d = hasil.data[0];
        form.value = { id: d.id_jadwal, kegiatan: d.kegiatan, hari: d.hari, jam_mulai: d.jam_mulai, jam_selesai: d.jam_selesai, tempat: d.tempat };
        pesan.value = "";
        kotakform.value.showModal();
    }

    // Tombol Simpan: cek isian, lalu menambah atau mengubah tergantung form.id
    async function simpandata() {
        let f = form.value;
        if (f.kegiatan.trim() == "" || f.jam_mulai == "" || f.jam_selesai == "") {
            pesan.value = "Isi kegiatan, jam mulai, dan jam selesai dulu.";
            return;
        }
        // Jam berbentuk teks "08:00", jadi bisa dibandingkan langsung sesuai urutan
        if (f.jam_selesai <= f.jam_mulai) {
            pesan.value = "Jam selesai harus setelah jam mulai.";
            return;
        }
        proses.value = true;
        let hasil = await kirimData(f.id == null ? "addjadwal" : "updatejadwal", { ...f, id_pengguna: pengguna.id_pengguna });
        proses.value = false;
        if (hasil.kode == "01") {
            kotakform.value.close();
            hariPilihan.value = f.hari; // di HP, pindah ke hari yang baru disimpan
            pesanSukses(hasil.status);
            ambilData();
        } else {
            pesan.value = hasil.status;
        }
    }

    // Tutup form dulu supaya pertanyaan SweetAlert2 tidak tertutup oleh <dialog>
    async function hapus() {
        kotakform.value.close();
        if (await tanya("Hapus jadwal ini?", form.value.kegiatan + " akan dihapus dan tidak bisa dikembalikan.", "Hapus")) {
            let hasil = await kirimData("deletejadwal", { id: form.value.id, id_pengguna: pengguna.id_pengguna });
            if (hasil.kode == "01") {
                pesanSukses(hasil.status);
                ambilData();
            } else {
                pesanGagal(hasil.status);
            }
        }
    }

    onMounted(() => {
        ambilData();
    });
</script>
