<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shdk extends Model
{
    protected $table = 'shdks';
    protected $fillable = ['shdk'];

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
