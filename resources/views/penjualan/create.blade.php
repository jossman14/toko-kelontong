<x-layout judul="Kasir">
    <h1>Kasir</h1>
    <noscript><p class="pesan salah">Kasir membutuhkan JavaScript.</p></noscript>
    @if ($barang->isEmpty())
        <section class="kertas kosong"><p>Belum ada barang yang bisa dijual.</p><a class="tombol" href="{{ route('barang.create') }}">Tambah barang</a></section>
    @else
    <div class="kasir" id="kasir">
        <section aria-label="Pilih barang">
            <div class="cari"><label for="cari-barang">Cari barang</label><input type="search" id="cari-barang" autocomplete="off" autofocus></div>
            <ul class="rak" id="rak"></ul>
            <p class="kosong" id="rak-kosong" hidden>Tidak ada barang dengan nama itu.</p>
            <p class="bantuan" id="rak-lebih" hidden></p>
        </section>
        <form method="post" action="{{ route('penjualan.store') }}" class="nota" id="nota" data-sekali>
            @csrf
            <input type="hidden" name="kunci" value="{{ $kunci }}">
            <h2>Nota</h2>
            @foreach (['item', 'item.*', 'kunci'] as $k)@error($k)<p class="galat" role="alert">{{ $message }}</p>@enderror @endforeach
            <p id="nota-kosong">Ketuk barang untuk memasukkannya ke nota.</p>
            <ul id="nota-isi"></ul>
            <p class="jumlah"><span>Total</span><output id="total">Rp0</output></p>
            <x-isian nama="id_pembeli" label="Pembeli" :pilihan="$pembeli" kosong="Umum" />
            <x-isian nama="bayar" label="Uang diterima (Rp)" tipe="number" required />
            <button type="button" class="tautan" id="uang-pas">Uang pas</button>
            <p class="jumlah kecil" id="selisih" role="status"></p>
            <button type="submit" class="tombol penuh" id="simpan" disabled>Simpan transaksi</button>
        </form>
        <p class="sr" id="kabar" role="status"></p>
    </div>
    <script type="application/json" id="data-kasir">{!! json_encode(['barang' => $barang, 'lama' => array_values((array) old('item', []))], JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>
    @endif
</x-layout>
