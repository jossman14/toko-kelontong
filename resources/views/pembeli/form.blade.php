<x-form :judul="$pembeli->exists ? 'Ubah pembeli' : 'Tambah pembeli'" :model="$pembeli" jalur="pembeli">
    <x-isian nama="nama" label="Nama" :nilai="$pembeli->nama" required maxlength="255" />
    <x-isian nama="alamat" label="Alamat" :nilai="$pembeli->alamat" maxlength="255" />
    <x-isian nama="no_hp" label="No. HP" tipe="tel" :nilai="$pembeli->no_hp" maxlength="30" />
</x-form>
