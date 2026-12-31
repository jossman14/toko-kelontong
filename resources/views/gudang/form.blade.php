<x-form :judul="$gudang->exists ? 'Ubah stok gudang' : 'Tambah stok gudang'" :model="$gudang" jalur="gudang">
    <x-isian nama="id_barang" label="Barang" :pilihan="$barang" :nilai="$gudang->id_barang" required />
    <x-isian nama="jumlah_barang" label="Jumlah" tipe="number" :nilai="$gudang->jumlah_barang" required />
</x-form>
