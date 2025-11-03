<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario_Sucursal_Lote extends Model
{
    use HasFactory;

    protected $fillable = [
        'lote_id',
        'sucursal_id',
        'cantidad_sucursal'
    ];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursale::class);
    }
}
