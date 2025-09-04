<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perkawinan extends Model
{
    protected $table = 'perkawinans';
    protected $fillable = ['status'];

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
