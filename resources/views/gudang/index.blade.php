<x-layout judul="Gudang">
    <div class="kepala"><h1>Gudang</h1><a class="tombol" href="{{ route('gudang.create') }}">Tambah stok gudang</a></div>
    @error('jumlah')<p class="pesan salah" role="alert">{{ $message }}</p>@enderror
    @if ($data->isEmpty())<p class="kosong">Gudang kosong. Stok di sini belum bisa dijual sebelum dipindahkan ke toko.</p>@else
    <table>
        <thead><tr><th>Barang</th><th class="angka">Di gudang</th><th>Pindahkan ke toko</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        @foreach ($data as $g)
            @php($nama = $g->barang->nama_barang ?? 'Barang tidak dikenal')
            <tr><th scope="row">{{ $nama }}</th><td class="angka" data-label="Di gudang">{{ $g->jumlah_barang }}</td>
                <td data-label="Pindahkan">@if ($g->jumlah_barang && $g->barang && ! $g->barang->trashed())<form method="post" action="{{ route('gudang.pindah', $g) }}" class="pindah">@csrf<input type="number" name="jumlah" min="1" max="{{ $g->jumlah_barang }}" step="1" inputmode="numeric" required aria-label="Jumlah {{ $nama }} yang dipindahkan"><button type="submit" class="tombol garis">Pindahkan</button></form>@else - @endif</td>
                <td class="aksi"><a href="{{ route('gudang.edit', $g) }}" aria-label="Ubah stok gudang {{ $nama }}">Ubah</a><x-hapus :ke="route('gudang.destroy', $g)" :tanya="'Hapus catatan stok gudang '.$nama.'?'" /></td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
