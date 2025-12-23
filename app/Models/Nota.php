<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $table = 'nota';
    protected $primaryKey = 'nomorfaktur';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nomorfaktur',
        'nomorplat',
        'idpegawaikasir',
        'idpegawaimekanik',
        'tanggal',
        'jam',
        'diskon',
        'grandtotal',
        'memo'
    ];

    public function detailnota()
    {
    return $this->hasMany(
        DetailNota::class,
        'nomorfaktur',
        'nomorfaktur'
    );
    }

    public function kendaraan()
    {
    return $this->belongsTo(
        Kendaraan::class,
        'nomorplat',
        'nomorplat'
    );
    }

    public function kasir()
    {
    return $this->belongsTo(
        Pegawai::class,
        'idpegawaikasir',
        'idpegawai'
    );
    }

    public function mekanik()
    {
    return $this->belongsTo(
        Pegawai::class,
        'idpegawaimekanik',
        'idpegawai'
    );
    }

    
}