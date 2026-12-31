<x-layout judul="Utang pembeli">
    <div class="kepala"><h1>Utang pembeli</h1><a class="tombol garis" href="{{ route('hutang.create') }}">Catat utang lama</a></div>
    @if ($data->isEmpty())<p class="kosong">Tidak ada utang. Utang tercatat sendiri saat uang di kasir kurang.</p>@else
    <p class="total-utang">Total belum dibayar <strong>@rupiah($total)</strong></p>
    <table>
        <thead><tr><th>Pembeli</th><th>Tanggal</th><th>Nota</th><th class="angka">Sisa</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        @foreach ($data as $h)
            @php($nama = $h->pembeli->nama ?? 'Tanpa nama')
            <tr><th scope="row">{{ $nama }}</th><td data-label="Tanggal">{{ $h->created_at?->translatedFormat('j M Y') ?? '-' }}</td><td data-label="Nota">@if ($h->id_penjualan)<a href="{{ url('penjualan/'.$h->id_penjualan) }}">#{{ $h->id_penjualan }}</a>@else Tanpa nota @endif</td><td class="angka" data-label="Sisa">@if ($h->jumlah_kurang)@rupiah($h->jumlah_kurang)@else Lunas @endif</td>
                <td class="aksi">@if ($h->jumlah_kurang)<a href="{{ route('piutang.create', ['hutang' => $h->id]) }}" aria-label="Terima pembayaran dari {{ $nama }}">Terima pembayaran</a>@endif @unless ($h->id_penjualan)<x-hapus :ke="route('hutang.destroy', $h)" :tanya="'Hapus catatan utang '.$nama.'?'" />@endunless</td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
