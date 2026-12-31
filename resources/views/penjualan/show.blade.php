<x-layout :judul="'Nota #'.$penjualan->id">
    <div class="kepala tak-cetak"><h1>Nota #{{ $penjualan->id }}</h1><a class="tombol" href="{{ route('penjualan.create') }}">Transaksi baru</a></div>
    <article class="nota cetak">
        <h2>{{ config('app.name') }}</h2>
        <p>Nota #{{ $penjualan->id }}, {{ $penjualan->created_at?->translatedFormat('j F Y, H.i') }}<br>Pembeli: {{ $penjualan->pembeli->nama ?? 'Umum' }}</p>
        <ul>
            @forelse ($penjualan->detail as $d)
                <li><span>{{ $d->barang->nama_barang ?? 'Barang tidak dikenal' }}<small>{{ $d->jumlah_barang }} × @rupiah($d->jumlah_barang ? intdiv($d->jumlah_harga, $d->jumlah_barang) : 0)</small></span><b>@rupiah($d->jumlah_harga)</b></li>
            @empty<li>Tidak ada rincian barang.</li>@endforelse
        </ul>
        <p class="jumlah"><span>Total</span><b>@rupiah($penjualan->jumlah_total)</b></p>
        @if ($penjualan->bayar !== null)
            <p class="jumlah kecil"><span>Diterima</span><b>@rupiah($penjualan->bayar)</b></p>
            @if ($penjualan->bayar >= $penjualan->jumlah_total)<p class="jumlah kecil"><span>Kembali</span><b>@rupiah($penjualan->bayar - $penjualan->jumlah_total)</b></p>@endif
        @endif
        @if ($penjualan->hutang)<p class="jumlah kecil"><span>Sisa utang</span><b>{{ $penjualan->hutang->jumlah_kurang ? '' : 'Lunas' }}@if ($penjualan->hutang->jumlah_kurang)@rupiah($penjualan->hutang->jumlah_kurang)@endif</b></p>@endif
    </article>
    <div class="aksi tak-cetak">
        <button type="button" class="tombol garis" id="cetak" hidden>Cetak</button>
        @if ($penjualan->hutang?->jumlah_kurang)<a class="tombol garis" href="{{ route('piutang.create', ['hutang' => $penjualan->hutang->id]) }}">Terima pembayaran</a>@endif
        <x-hapus :ke="route('penjualan.destroy', $penjualan)" teks="Batalkan nota" :tanya="'Batalkan nota #'.$penjualan->id.'? Stok dikembalikan, utang dan pembayarannya ikut dibatalkan.'" />
    </div>
</x-layout>
