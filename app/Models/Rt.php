<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rt extends Model
{
    protected $table = 'rts';
    protected $key = 'id';
    protected $fillable = ['nama','nama_rt','rw_id','periode'];

    
    public function rw(): BelongsTo
    {
        return $this->belongsTo(Rw::class);
    }

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
