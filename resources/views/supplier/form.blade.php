<x-form :judul="$supplier->exists ? 'Ubah supplier' : 'Tambah supplier'" :model="$supplier" jalur="supplier">
    <x-isian nama="nama_supplier" label="Nama supplier" :nilai="$supplier->nama_supplier" required maxlength="255" />
    <x-isian nama="alamat" label="Alamat" :nilai="$supplier->alamat" maxlength="255" />
    <x-isian nama="no_hp" label="No. HP" tipe="tel" :nilai="$supplier->no_hp" maxlength="30" />
    <x-isian nama="catatan" label="Catatan" tipe="textarea" :nilai="$supplier->catatan" maxlength="2000" />
</x-form>
