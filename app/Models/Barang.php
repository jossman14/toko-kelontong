<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use SoftDeletes;

    public const STOK_TIPIS = 5;

    protected $table = 'barangs';

    protected $fillable = ['nama_barang', 'harga', 'diskon', 'jumlah_stok', 'kadaluarsa', 'id_supplier'];

    protected function casts(): array
    {
        return ['harga' => 'integer', 'diskon' => 'integer', 'jumlah_stok' => 'integer', 'kadaluarsa' => 'date'];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier')->withTrashed();
    }

    /** Harga satuan setelah potongan. */
    public function hargaJual(): int
    {
        return max(0, $this->harga - $this->diskon);
    }
}
