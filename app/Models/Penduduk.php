<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penduduk extends Model
{
    protected $table = 'penduduks';
    // protected $primaryKey = 'id';
    protected $fillable = [
        'nik','nama','jk','tmpt_lhr','tgl_lhr','agama', 'ayah','ibu' ,'alamat','gdr_id','pekerjaan_id',
        'pendidikan_id','perkawinan_id','shdk_id','rt_id','rw_id'
    ];

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(Pekerjaan::class);
    }

    public function pendidikan(): BelongsTo
    {
        return $this->belongsTo(Pendidikan::class);
    }

    public function perkawinan(): BelongsTo
    {
        return $this->belongsTo(Perkawinan::class);
    }

    public function gdr(): BelongsTo
    {
        return $this->belongsTo(Gdr::class);
    }

    public function shdk(): BelongsTo
    {
        return $this->belongsTo(Shdk::class);
    }


    public function rw(): BelongsTo
    {
        return $this->belongsTo(Rw::class);
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function kepalakeluarga() : HasOne
    {
        return $this->hasOne(Kepalakeluarga::class);
    }

    public function anggotaKeluarga()
    {
        return $this->hasMany(Anggota_keluarga::class);
    }

    



}
