<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gdr extends Model
{

    protected $table = 'gdrs';
    protected $key = 'id';
    protected $fillable = ['nama_gdr'];

    // protected $quarded   = [];


    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
