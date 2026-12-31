<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gudang extends Model
{
    use SoftDeletes;

    protected $table = 'gudangs';

    protected $fillable = ['id_barang', 'jumlah_barang'];

    protected function casts(): array
    {
        return ['jumlah_barang' => 'integer'];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang')->withTrashed();
    }
}
