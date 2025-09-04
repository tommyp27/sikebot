<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kepalakeluarga extends Model
{
    protected $table    = 'kepalakeluargas';
    protected $key = 'id';
   
    protected $fillable = ['no_kk', 'penduduk_id'];

     public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function anggotaKeluarga()
    {
        return $this->hasMany(Anggota_keluarga::class);
    }

    
}
