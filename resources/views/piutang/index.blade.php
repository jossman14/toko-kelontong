<x-layout judul="Pembayaran utang">
    <div class="kepala"><h1>Pembayaran utang</h1><a class="tombol" href="{{ route('piutang.create') }}">Terima pembayaran</a></div>
    @if ($data->isEmpty())<p class="kosong">Belum ada pembayaran utang.</p>@else
    <table>
        <thead><tr><th>Pembeli</th><th>Waktu</th><th>Nota</th><th class="angka">Dibayar</th><th><span class="sr">Aksi</span></th></tr></thead>
        <tbody>
        @foreach ($data as $p)
            <tr><th scope="row">{{ $p->pembeli->nama ?? 'Tanpa nama' }}</th><td data-label="Waktu">{{ $p->created_at?->translatedFormat('j M Y, H.i') ?? '-' }}</td><td data-label="Nota">@if ($p->id_penjualan)<a href="{{ url('penjualan/'.$p->id_penjualan) }}">#{{ $p->id_penjualan }}</a>@else Tanpa nota @endif</td><td class="angka" data-label="Dibayar">@rupiah($p->jumlah_bayar)</td>
                <td class="aksi"><x-hapus :ke="route('piutang.destroy', $p)" teks="Batalkan" tanya="Batalkan pembayaran ini? Jumlahnya kembali menjadi utang." /></td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $data->links() }}@endif
</x-layout>
