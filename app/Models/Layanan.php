<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'namabarangdanlayanan',
        'harga',
        'satuan'
    ];

    public function detailnota()
    {
    return $this->hasMany(
        DetailNota::class,
        'kode',
        'kode'
    );
    }

}

