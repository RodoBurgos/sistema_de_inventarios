<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class LoteController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.lotes.index');
    }

    public function listado_lotes(Request $request)
    {
        // Carga los lotes junto con sus relaciones: producto y proveedor
        $query = Lote::with('producto','proveedor');

        // Obtiene los filtros de fecha desde el request
        $fecha_desde = $request->input('fecha_desde');
        $fecha_hasta = $request->input('fecha_hasta');

        // Si se proporcionan ambas fechas, filtra los lotes por fecha de vencimiento
        if ($fecha_desde && $fecha_hasta)
        {
            $query->whereBetween('fecha_vencimiento', [$fecha_desde, $fecha_hasta]);
        }

        // Si el usuario escribió algo en el buscador de DataTables, aplica búsqueda
        if ($request->has('search') && $request->search['value'])
        {
            $buscar = $request->search['value'];

            $query->where(function ($q) use ($buscar)
            {
                $q->where('codigo_lote', 'like', "%{$buscar}%") // Busca por código de lote
                ->orWhereHas('producto', function ($q2) use ($buscar)
                {
                    $q2->where('nombre', 'like', "%{$buscar}%"); // Busca por nombre de producto
                })
                ->orWhereHas('proveedor', function ($q3) use ($buscar)
                {
                    $q3->where('nombre', 'like', "%{$buscar}%")   // Busca por nombre del proveedor
                        ->orWhere('apellido', 'like', "%{$buscar}%"); // o por apellido
                });
            });
        }

        // Cuenta cuántos registros hay después de aplicar los filtros
        $total = $query->count();

        // Obtiene la fecha actual una sola vez para usarla en el cálculo de vencimiento
        $hoy = Carbon::now();

        // Aplica paginación y transforma cada lote en un array con los datos que necesita DataTables
        $lotes = $query
            ->skip($request->start) // Salta los primeros N registros (paginación)
            ->take($request->length) // Toma solo los registros necesarios para esta página
            ->get() // Ejecuta la consulta
            ->map(function ($lote, $index) use ($request, $hoy)
            {
                $fecha_vencimiento = Carbon::parse($lote->fecha_vencimiento); // Convierte la fecha a objeto Carbon

                return [
                    'contador' => $request->start + $index + 1, // Número de fila en la tabla
                    'codigo_lote' => $lote->codigo_lote,
                    'producto' => $lote->producto->nombre,
                    'proveedor' => $lote->proveedor->nombre.' - '.$lote->proveedor->apellido,
                    'fecha_entrada' => $lote->fecha_entrada,
                    'fecha_vencimiento' => $lote->fecha_vencimiento,
                    'cantidad_actual' => $lote->cantidad_actual,
                    'is_expired' => $fecha_vencimiento->isPast(), // true si ya venció
                    'days_to_expire' => $hoy->diffInDays($fecha_vencimiento, false) // días restantes (negativo si ya venció)
                ];
            });

        // Devuelve los datos en el formato que espera DataTables
        return response()->json([
            'data' => $lotes, // Datos paginados y transformados
            'recordsTotal' => $total, // Total de registros sin paginar
            'recordsFiltered' => $total // Total después de filtros (igual al anterior si no hay filtros adicionales)
        ]);
    }
}
