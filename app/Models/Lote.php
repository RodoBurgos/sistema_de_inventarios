<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'proveedor_id',
        'codigo_lote',
        'fecha_entrada',
        'fecha_vencimiento',
        'cantidad_inicial',
        'cantidad_actual',
        'precio_compra',
        'precio_venta',
        'estado'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedore::class);
    }

    public function inventarioSucursalLotes()
    {
        return $this->hasMany(Inventario_Sucursal_Lote::class);
    }

    public function movimiento_inventarios()
    {
        return $this->hasMany(Movimiento_Inventario::class);
    }

    public function detalles()
    {
        return $this->hasMany(Detalle_Compra::class);
    }
}
