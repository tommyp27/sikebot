<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rw extends Model
{
    protected $table = 'rws';
    protected $key = 'id';
    protected $fillable = ['nama','nama_rw','periode'];

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
    

    public function rt(): HasMany
    {
        return $this->hasMany(Rt::class,'rw_id');
    }
}
