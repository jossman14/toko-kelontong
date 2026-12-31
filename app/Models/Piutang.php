<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Pembayaran utang yang diterima toko. Nama tabel lama dipertahankan. */
class Piutang extends Model
{
    use SoftDeletes;

    protected $table = 'piutangs';

    protected $fillable = ['id_pembeli', 'id_penjualan', 'id_hutang', 'jumlah_bayar'];

    protected function casts(): array
    {
        return ['jumlah_bayar' => 'integer'];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli')->withTrashed();
    }
}
