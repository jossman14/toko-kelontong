<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembeli extends Model
{
    use SoftDeletes;

    protected $table = 'pembelis';

    protected $fillable = ['nama', 'alamat', 'no_hp'];

    public function hutang(): HasMany
    {
        return $this->hasMany(Hutang::class, 'id_pembeli');
    }
}
