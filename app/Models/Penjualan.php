<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penjualan extends Model
{
    use SoftDeletes;

    protected $table = 'penjualans';

    protected $fillable = ['id_pembeli', 'jumlah_total', 'bayar', 'kunci'];

    protected function casts(): array
    {
        return ['jumlah_total' => 'integer', 'bayar' => 'integer'];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli')->withTrashed();
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
    }

    public function hutang(): HasOne
    {
        return $this->hasOne(Hutang::class, 'id_penjualan');
    }
}
