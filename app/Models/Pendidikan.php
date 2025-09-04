<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendidikan extends Model
{
    protected $table = 'pendidikans';
    protected $fillable = ['pendidikan'];

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
