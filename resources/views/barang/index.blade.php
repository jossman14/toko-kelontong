<x-layout judul="Barang">
    <div class="kepala"><h1>Barang</h1><a class="tombol" href="{{ route('barang.create') }}">Tambah barang</a></div>
    <form class="cari" role="search"><label for="q">Cari nama barang</label><div><input type="search" id="q" name="q" value="{{ $cari }}" maxlength="100"><button type="submit" class="tombol garis">Cari</button></div></form>
    @if ($data->isEmpty())
        <p class="kosong">{{ $cari === '' ? 'Belum ada barang.' : "Tidak ada barang bernama \"$cari\"." }}</p>
    @else
    <table>
        <thead><tr><th>Nama</th><th class="angka">Harga jual</th><th class="angka">Stok</th><th>Kedaluwarsa</th><th>Supplier</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        @foreach ($data as $b)
            <tr>
                <th scope="row">{{ $b->nama_barang }}</th>
                <td class="angka" data-label="Harga jual">@rupiah($b->hargaJual()) @if ($b->diskon)<s><span class="sr">Harga asal </span>@rupiah($b->harga)</s>@endif</td>
                <td class="angka" data-label="Stok"><span @class(['habis' => $b->jumlah_stok <= App\Models\Barang::STOK_TIPIS])>{{ $b->jumlah_stok ?: 'Habis' }}</span></td>
                <td data-label="Kedaluwarsa">{{ $b->kadaluarsa?->translatedFormat('j M Y') ?? '-' }}</td>
                <td data-label="Supplier">{{ $b->supplier->nama_supplier ?? '-' }}</td>
                <td class="aksi"><a href="{{ route('barang.edit', $b) }}" aria-label="Ubah {{ $b->nama_barang }}">Ubah</a><x-hapus :ke="route('barang.destroy', $b)" :tanya="'Hapus '.$b->nama_barang.'?'" /></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}
    @endif
</x-layout>
