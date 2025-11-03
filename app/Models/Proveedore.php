<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedore extends Model
{
    use HasFactory;

    protected $fillable = [
        'empresa',
        'nombre',
        'apellido',
        'direccion',
        'celular',
        'telefono',
        'email'
    ];

    public function lotes()
    {
        return $this->hasMany(Lote::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }
}
