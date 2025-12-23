<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'idpelanggan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idpelanggan',
        'nama',
        'telepon',
        'alamat'
    ];

    // Tambahkan relationship ini
    public function kendaraan()
    {
        return $this->hasMany(
            Kendaraan::class,
            'idpelanggan',
            'idpelanggan'
        );
    }
}