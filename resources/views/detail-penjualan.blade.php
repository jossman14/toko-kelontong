<x-layout judul="Barang terjual">
    <h1>Barang terjual</h1>
    @if ($data->isEmpty())<p class="kosong">Belum ada barang terjual.</p>@else
    <table>
        <thead><tr><th>Barang</th><th class="angka">Jumlah</th><th class="angka">Harga</th><th>Pembeli</th><th>Status</th><th>Nota</th></tr></thead>
        <tbody>
        @foreach ($data as $d)
            <tr><th scope="row">{{ $d->barang->nama_barang ?? 'Barang tidak dikenal' }}</th><td class="angka" data-label="Jumlah">{{ $d->jumlah_barang }}</td><td class="angka" data-label="Harga">@rupiah($d->jumlah_harga)</td><td data-label="Pembeli">{{ $d->pembeli->nama ?? 'Umum' }}</td><td data-label="Status">{{ $d->lunas === App\Models\DetailPenjualan::LUNAS ? 'Lunas' : 'Belum lunas' }}</td><td data-label="Nota">@if ($d->id_penjualan)<a href="{{ url('penjualan/'.$d->id_penjualan) }}">#{{ $d->id_penjualan }}</a>@else - @endif</td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
