<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailNota extends Model
{
    protected $table = 'detailnota';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    // Composite key
    protected $guarded = [];

    public function nota()
    {
        return $this->belongsTo(
            Nota::class,
            'nomorfaktur',
            'nomorfaktur'
        );
    }

    public function layanan()
    {
        return $this->belongsTo(
            Layanan::class,
            'kode',
            'kode'
        );
    }

    // Override untuk handle composite key
    public function getKey()
    {
        return [$this->nomorfaktur, $this->kode];
    }

    public function getRouteKey()
    {
        return "{$this->nomorfaktur},{$this->kode}";
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $keys = explode(',', $value);
        return $this->where('nomorfaktur', $keys[0])
                    ->where('kode', $keys[1])
                    ->firstOrFail();
    }
}