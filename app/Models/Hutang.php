<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Utang pembeli ke toko. jumlah_kurang adalah sisa yang belum dibayar. */
class Hutang extends Model
{
    use SoftDeletes;

    protected $table = 'hutangs';

    protected $fillable = ['id_pembeli', 'id_penjualan', 'jumlah_kurang'];

    protected function casts(): array
    {
        return ['jumlah_kurang' => 'integer'];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli')->withTrashed();
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Piutang::class, 'id_hutang');
    }

    /** Ubah sisa utang dan samakan status lunas pada nota asalnya. */
    public function setSisa(int $sisa): void
    {
        $this->update(['jumlah_kurang' => $sisa]);
        if ($this->id_penjualan) {
            DetailPenjualan::where('id_penjualan', $this->id_penjualan)
                ->update(['lunas' => $sisa === 0 ? DetailPenjualan::LUNAS : DetailPenjualan::BELUM_LUNAS]);
        }
    }
}
