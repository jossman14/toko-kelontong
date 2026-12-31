<x-layout judul="Supplier">
    <div class="kepala"><h1>Supplier</h1><a class="tombol" href="{{ route('supplier.create') }}">Tambah supplier</a></div>
    @if ($data->isEmpty())<p class="kosong">Belum ada supplier.</p>@else
    <table>
        <thead><tr><th>Nama</th><th>Alamat</th><th>No. HP</th><th>Catatan</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        @foreach ($data as $s)
            <tr><th scope="row">{{ $s->nama_supplier }}</th><td data-label="Alamat">{{ $s->alamat ?? '-' }}</td><td data-label="No. HP">{{ $s->no_hp ?? '-' }}</td><td data-label="Catatan">{{ $s->catatan ?? '-' }}</td>
                <td class="aksi"><a href="{{ route('supplier.edit', $s) }}" aria-label="Ubah {{ $s->nama_supplier }}">Ubah</a><x-hapus :ke="route('supplier.destroy', $s)" :tanya="'Hapus '.$s->nama_supplier.'?'" /></td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
