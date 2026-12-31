<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPenjualan extends Model
{
    use SoftDeletes;

    public const LUNAS = 'lunas';

    public const BELUM_LUNAS = 'tidak lunas';

    protected $table = 'detail_penjualans';

    protected $fillable = ['id_pembeli', 'id_barang', 'jumlah_barang', 'jumlah_harga', 'lunas', 'id_penjualan'];

    protected function casts(): array
    {
        return ['jumlah_barang' => 'integer', 'jumlah_harga' => 'integer'];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli')->withTrashed();
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang')->withTrashed();
    }
}
