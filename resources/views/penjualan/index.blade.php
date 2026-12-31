<x-layout judul="Nota penjualan">
    <div class="kepala"><h1>Nota penjualan</h1><a class="tombol" href="{{ route('penjualan.create') }}">Buka kasir</a></div>
    @if ($data->isEmpty())<p class="kosong">Belum ada transaksi.</p>@else
    <table>
        <thead><tr><th>Nota</th><th>Waktu</th><th>Pembeli</th><th class="angka">Total</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($data as $n)
            <tr><th scope="row"><a href="{{ route('penjualan.show', $n) }}">#{{ $n->id }}</a></th><td data-label="Waktu">{{ $n->created_at?->translatedFormat('j M Y, H.i') ?? '-' }}</td><td data-label="Pembeli">{{ $n->pembeli->nama ?? 'Umum' }}</td><td class="angka" data-label="Total">@rupiah($n->jumlah_total)</td>
                <td data-label="Status">@if ($n->hutang?->jumlah_kurang)<span class="habis">Kurang @rupiah($n->hutang->jumlah_kurang)</span>@else{{ $n->bayar === null ? 'Data lama' : 'Lunas' }}@endif</td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
