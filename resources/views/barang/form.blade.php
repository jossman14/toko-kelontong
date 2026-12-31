<x-form :judul="$barang->exists ? 'Ubah barang' : 'Tambah barang'" :model="$barang" jalur="barang">
    <x-isian nama="nama_barang" label="Nama barang" :nilai="$barang->nama_barang" required maxlength="255" />
    <x-isian nama="harga" label="Harga (Rp)" tipe="number" :nilai="$barang->harga" required bantuan="Angka saja, contoh 12500" />
    <x-isian nama="diskon" label="Potongan per barang (Rp)" tipe="number" :nilai="$barang->diskon" required bantuan="Dalam rupiah, bukan persen. Isi 0 bila tidak ada." />
    <x-isian nama="jumlah_stok" label="Stok di toko" tipe="number" :nilai="$barang->jumlah_stok" required />
    <x-isian nama="kadaluarsa" label="Tanggal kedaluwarsa" tipe="date" :nilai="$barang->kadaluarsa?->format('Y-m-d')" />
    <x-isian nama="id_supplier" label="Supplier" :pilihan="$supplier" kosong="Tanpa supplier" :nilai="$barang->id_supplier" />
</x-form>
