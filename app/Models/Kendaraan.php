<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $primaryKey = 'nomorplat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nomorplat',
        'idpelanggan',
        'namakendaraan'
    ];

    public function pelanggan()
    {
    return $this->belongsTo(
        Pelanggan::class,
        'idpelanggan',
        'idpelanggan'
    );
    }
    

}
