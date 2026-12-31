<x-form judul="Terima pembayaran utang" jalur="piutang" tombol="Catat pembayaran">
    @if ($hutang->isEmpty())<p>Tidak ada utang yang belum lunas.</p>@endif
    <x-isian nama="id_hutang" label="Utang" :nilai="$pilih" required
        :pilihan="$hutang->mapWithKeys(fn ($h) => [$h->id => ($h->pembeli->nama ?? 'Tanpa nama').', '.($h->id_penjualan ? 'nota #'.$h->id_penjualan : 'tanpa nota').', sisa Rp'.number_format($h->jumlah_kurang, 0, ',', '.')])" />
    <x-isian nama="jumlah_bayar" label="Jumlah dibayar (Rp)" tipe="number" required />
</x-form>
