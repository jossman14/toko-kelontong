<?php

return [
    'required' => ':attribute wajib diisi.',
    'integer' => ':attribute harus angka bulat tanpa titik atau koma.',
    'email' => ':attribute tidak valid.',
    'string' => ':attribute harus berupa teks.',
    'array' => ':attribute tidak valid.',
    'uuid' => ':attribute tidak valid. Muat ulang halaman.',
    'exists' => ':attribute yang dipilih tidak ditemukan.',
    'distinct' => ':attribute tercatat dua kali.',
    'regex' => ':attribute tidak valid.',
    'date_format' => ':attribute harus tanggal yang valid.',
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.', 'array' => ':attribute minimal :min.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.', 'array' => ':attribute maksimal :max.'],
    'lte' => ['numeric' => ':attribute tidak boleh lebih dari :value.'],
    'attributes' => [
        'nama_barang' => 'Nama barang', 'harga' => 'Harga', 'diskon' => 'Potongan', 'jumlah_stok' => 'Stok', 'kadaluarsa' => 'Tanggal kedaluwarsa',
        'id_supplier' => 'Supplier', 'nama_supplier' => 'Nama supplier', 'nama' => 'Nama', 'alamat' => 'Alamat', 'no_hp' => 'No. HP', 'catatan' => 'Catatan',
        'id_barang' => 'Barang', 'jumlah_barang' => 'Jumlah', 'jumlah' => 'Jumlah', 'id_pembeli' => 'Pembeli', 'bayar' => 'Uang diterima', 'item' => 'Isi nota',
        'item.*.id_barang' => 'Barang', 'item.*.jumlah' => 'Jumlah barang', 'kunci' => 'Kunci transaksi', 'jumlah_kurang' => 'Jumlah utang', 'id_hutang' => 'Utang',
        'jumlah_bayar' => 'Jumlah dibayar', 'email' => 'Email', 'password' => 'Kata sandi', 'name' => 'Nama',
    ],
];
