<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota_keluarga extends Model
{
    
   
    protected $table = 'anggota_keluargas'; // sesuaikan jika berbeda

    // Pilih salah satu:
    // a) daftar fillable spesifik:
    protected $fillable = ['kepalakeluarga_id', 'penduduk_id', 'nik','nama','jk','tmpt_lhr','tgl_lhr','agama', 'alamat','gdr_id','pekerjaan_id',
        'pendidikan_id','perkawinan_id','shdk_id','rt_id','rw_id'];

    // atau
    // b) buka semua (cepat untuk debug, tapi kurang ketat):
    // protected $guarded = [];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function kepalaKeluarga()
    {
        return $this->belongsTo(Kepalakeluarga::class, 'kepalakeluarga_id');
    }
}


    

