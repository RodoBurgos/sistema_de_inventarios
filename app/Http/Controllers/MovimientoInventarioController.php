<?php

namespace App\Http\Controllers;

use App\Models\Movimiento_Inventario;
use Illuminate\Http\Request;

class MovimientoInventarioController extends Controller
{
    public function index()
    {
        $movimientos = Movimiento_Inventario::all();

        return view('admin.movimientos.index',compact('movimientos'));
    }
}
