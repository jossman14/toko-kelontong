<x-layout judul="Pembeli">
    <div class="kepala"><h1>Pembeli</h1><a class="tombol" href="{{ route('pembeli.create') }}">Tambah pembeli</a></div>
    @if ($data->isEmpty())<p class="kosong">Belum ada pembeli. Pembeli hanya perlu dicatat bila ada yang berutang atau minta nota atas nama.</p>@else
    <table>
        <thead><tr><th>Nama</th><th>Alamat</th><th>No. HP</th><th class="angka">Utang</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        @foreach ($data as $p)
            <tr><th scope="row">{{ $p->nama }}</th><td data-label="Alamat">{{ $p->alamat ?? '-' }}</td><td data-label="No. HP">{{ $p->no_hp ?? '-' }}</td><td class="angka" data-label="Utang">@rupiah($p->hutang_sum_jumlah_kurang)</td>
                <td class="aksi"><a href="{{ route('pembeli.edit', $p) }}" aria-label="Ubah {{ $p->nama }}">Ubah</a><x-hapus :ke="route('pembeli.destroy', $p)" :tanya="'Hapus '.$p->nama.'?'" /></td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
