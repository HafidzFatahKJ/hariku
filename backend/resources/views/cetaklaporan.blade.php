<style>
    table, th, td { border: 1px solid black; padding: 5px; }
    .warna { background-color: #2563b8; color: white; }
</style>
<h2 style="text-align: center;">Laporan Bulanan HariKu</h2>
<p>Nama: {{ $pengguna->nama }}<br>Bulan: {{ $bulan }}<br>Total EXP: {{ $pengguna->exp }} &middot; Poin: {{ $pengguna->poin }}</p>

<h3>Rekap per Kebiasaan</h3>
<table style="border-collapse: collapse; width: 100%;">
    <tr>
        <td style="width: 5%;" class="warna">No</td>
        <td style="width: 45%;" class="warna">Kebiasaan</td>
        <td style="width: 20%;" class="warna">Kategori</td>
        <td style="width: 15%;" class="warna">Tingkat</td>
        <td style="width: 15%;" class="warna">Selesai</td>
    </tr>
    {{-- $loop->iteration = nomor urut perulangan (1, 2, 3, ...) --}}
    @foreach($dtkebiasaan as $k)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $k->nama_kebiasaan }}</td>
        <td>{{ $k->nama_kategori ?? '-' }}</td>
        <td>{{ $k->tingkat }}</td>
        <td>{{ $k->jumlah }} kali</td>
    </tr>
    @endforeach
</table>

<h3>Rekap per Tanggal</h3>
<table style="border-collapse: collapse; width: 60%;">
    <tr>
        <td class="warna">Tanggal</td>
        <td class="warna">Kebiasaan Selesai</td>
    </tr>
    @foreach($dtharian as $h)
    <tr>
        <td>{{ $h->tanggal }}</td>
        <td>{{ $h->jumlah }}</td>
    </tr>
    @endforeach
</table>
