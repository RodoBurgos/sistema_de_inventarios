<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sucursale extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'estado'
    ];

    public function inventarioSucursalLotes()
    {
        return $this->hasMany(Inventario_Sucursal_Lote::class, 'sucursal_id');
    }

    public function movimiento_inventarios()
    {
        return $this->hasMany(Movimiento_Inventario::class);
    }
}
