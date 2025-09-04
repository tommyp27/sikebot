<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pekerjaan extends Model
{
    protected $table = 'pekerjaans';
    protected $key = 'id';
    protected $fillable = ['pekerjaan'];

    // protected $quarded   = [];


    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
