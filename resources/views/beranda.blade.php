<x-layout judul="Ringkasan">
    <div class="kepala"><h1>Ringkasan</h1><a class="tombol" href="{{ route('penjualan.create') }}">Buka kasir</a></div>
    @unless ($adaBarang)
        <section class="kertas kosong"><h2>Belum ada barang</h2><p>Kasir baru bisa dipakai setelah ada barang dengan harga dan stok.</p><a class="tombol" href="{{ route('barang.create') }}">Tambah barang pertama</a></section>
    @endunless
    <section class="kertas hari" aria-label="Hari ini">
        <div><p>Penjualan hari ini</p><strong>@rupiah($omzetHari)</strong><p>{{ $notaHari }} nota</p></div>
        <dl>
            <div><dt>Penjualan bulan ini</dt><dd>@rupiah($omzetBulan)</dd></div>
            <div><dt>Utang pembeli</dt><dd><a href="{{ url('hutang') }}">@rupiah($utang)</a> <span>dari {{ $penghutang }} orang</span></dd></div>
        </dl>
    </section>
    <div class="dua">
        <section>
            <h2>Stok tinggal sedikit</h2>
            <ul class="baris">
                @forelse ($tipis as $b)<li><a href="{{ route('barang.edit', $b) }}">{{ $b->nama_barang }}</a> <b @class(['habis' => ! $b->jumlah_stok])>{{ $b->jumlah_stok ?: 'Habis' }}</b></li>@empty<li>Tidak ada. Semua stok di atas {{ App\Models\Barang::STOK_TIPIS }}.</li>@endforelse
            </ul>
        </section>
        <section>
            <h2>Kedaluwarsa dalam 30 hari</h2>
            <ul class="baris">
                @forelse ($kadaluarsa as $b)<li><a href="{{ route('barang.edit', $b) }}">{{ $b->nama_barang }}</a> <b @class(['habis' => $b->kadaluarsa->isBefore(today())])>{{ $b->kadaluarsa->isBefore(today()) ? 'Lewat, ' : '' }}{{ $b->kadaluarsa->translatedFormat('j M Y') }}</b></li>@empty<li>Tidak ada.</li>@endforelse
            </ul>
        </section>
    </div>
    <section>
        <h2>Nota terakhir</h2>
        <ul class="baris">
            @forelse ($terbaru as $n)<li><a href="{{ route('penjualan.show', $n) }}">#{{ $n->id }}, {{ $n->pembeli->nama ?? 'Pembeli umum' }}</a> <b>@rupiah($n->jumlah_total)</b></li>@empty<li>Belum ada transaksi.</li>@endforelse
        </ul>
    </section>
</x-layout>
