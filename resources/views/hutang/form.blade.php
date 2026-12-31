<x-form judul="Catat utang lama" jalur="hutang">
    <x-isian nama="id_pembeli" label="Pembeli" :pilihan="$pembeli" required />
    <x-isian nama="jumlah_kurang" label="Jumlah utang (Rp)" tipe="number" required bantuan="Untuk utang sebelum memakai aplikasi ini. Utang dari kasir tercatat sendiri." />
</x-form>
