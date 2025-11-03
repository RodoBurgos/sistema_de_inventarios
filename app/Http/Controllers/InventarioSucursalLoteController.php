<?php

namespace App\Http\Controllers;

use App\Models\Inventario_Sucursal_Lote;
use App\Models\Sucursale;
use Illuminate\Http\Request;

class InventarioSucursalLoteController extends Controller
{
    public function index()
    {
        $sucursales = Sucursale::withCount('inventarioSucursalLotes')->get();

        foreach ($sucursales as $sucursal)
        {
            $sucursal->total_inventario = Inventario_Sucursal_Lote::where('sucursal_id','=',$sucursal->id)
                ->sum('cantidad_sucursal');
        }

        return view('admin.sucursales_por_lotes.index',compact('sucursales'));
    }

    public function mostrar_inventario_por_sucursal($id)
    {
        $sucursal = Sucursale::findOrFail($id);

        $inventario_sucursal_por_lotes = Inventario_Sucursal_Lote::where('sucursal_id',$id)
            ->with('lote.producto','lote.proveedor')
            ->get();

        return view('admin.sucursales_por_lotes.mostrar_inventario_por_sucursal', compact('sucursal','inventario_sucursal_por_lotes'));
    }
}
