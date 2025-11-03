<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Producto;
use App\Models\Proveedore;
use App\Models\Sucursale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Mail\CompraProveedorMail;
use App\Models\Inventario_Sucursal_Lote;
use App\Models\Movimiento_Inventario;
use Illuminate\Support\Facades\Mail;

class CompraController extends Controller
{
    public function index()
    {
        $compras = Compra::all();

        return view('admin.compras.index', compact('compras'));
    }

    public function listado_compras(Request $request)
    {
        $query = Compra::with('proveedor:id,nombre,apellido')
            ->orderBy('fecha_compra', 'desc');

        if ($request->has('search') && $request->search['value']) {
            $buscar = $request->search['value'];

            $query->where(function ($q) use ($buscar) {
                $q->where('fecha_compra', 'like', "%{$buscar}%")
                ->orWhereHas('proveedor', function ($q2) use ($buscar) {
                    $q2->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido', 'like', "%{$buscar}%");
                });
            });
        }

        $total = $query->count();

        $compras = $query
            ->skip($request->start)
            ->take($request->length)
            ->get()
            ->map(function ($compra, $index) use ($request) {
                return [
                    'contador' => $request->start + $index + 1, // ← contador global
                    'id' => $compra->id,
                    'proveedor' => $compra->proveedor->nombre.' '.$compra->proveedor->apellido,
                    'fecha_compra' => $compra->fecha_compra,
                    'total' => $compra->total,
                    'estado' => $compra->estado,
                    'id_encriptado' => encrypt($compra->id)
                ];
            });

        return response()->json([
            'data' => $compras,
            'recordsTotal' => $total,
            'recordsFiltered' => $total
        ]);
    }

    public function create()
    {
        //$productos = Producto::all();
        $proveedores = Proveedore::select('id','empresa','nombre','apellido')
            ->orderBy('apellido', 'asc')
            ->get();
        //$sucursales = Sucursale::all();

        return view('admin.compras.create', compact('proveedores'));
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            $request->validate([
                'proveedor_id' => 'required',
                'fecha_compra' => 'required',
            ]);

            // Registra en la tabla Categorías
            $compra = new Compra();
            $compra->proveedor_id = $request->proveedor_id;
            $compra->fecha_compra = $request->fecha_compra;
            $compra->total = 0;
            $compra->estado = 'PENDIENTE';
            $compra->observaciones = $request->observaciones;
            $compra->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.compras.edit',$compra->id)
                ->with('mensaje', 'Compra creada exitosamente, ahora puede agregar productos')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear la compra: " . $e->getMessage());

            return redirect()->route('admin.compras.create')
                ->with('mensaje', 'Hubo un error al registrar la compra. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $compra = Compra::findOrFail($id);

        $compra->load('detalles.producto','proveedor');

        $movimiento_entrada = Movimiento_Inventario::whereHas('lote', function($query) use ($compra)
        {
            $query->whereIn('id',$compra->detalles->pluck('lote_id'));
        })->where('tipo_movimiento', 'Entrada')->first();

        $sucursal_destino = null;

        if ($movimiento_entrada)
        {
            $sucursal_destino = Sucursale::find($movimiento_entrada->sucursal_id);
        }

        return view('admin.compras.show',compact('compra','sucursal_destino'));
    }

    public function edit($id)
    {
        $compra = Compra::find($id);

        $productos = Producto::all();
        $proveedores = Proveedore::all();
        $sucursales = Sucursale::all();

        return view('admin.compras.edit', compact('compra','productos', 'proveedores', 'sucursales'));
    }

    public function enviar_correo(Compra $compra)
    {
        // Esto viene de la relación del modelo
        $compra->load('detalles.producto','proveedor');

        // Actualiza el estado de la compra
        $compra->estado = 'Enviado al proveedor';
        $compra->save();

        $proveedor_email = $compra->proveedor->email;

        Mail::to($proveedor_email)->send(new CompraProveedorMail($compra));

        return redirect()->route('admin.compras.edit',$compra->id)
            ->with('mensaje', 'Correo enviado exitosamente al proveedor.')
            ->with('icono', 'success');
    }

    public function finalizar_compra(Request $request, Compra $compra)
    {
        // Esto viene de la relación del modelo
        $compra->load('detalles.producto','proveedor');

        if ($compra->detalles->isEmpty())
        {
            return redirect()->back()
                ->with('mensaje', 'No se puede finalizar la compra sin productos')
                ->with('icono', 'error');
        }

        $request->validate([
            'sucursal_id' => 'required'
        ]);

        // Inicia la Transacción
        DB::beginTransaction();

        try
        {
            foreach ($compra->detalles as $detalle)
            {
                // Esto viene de la relación del modelo
                $lote = $detalle->lote;
                $producto = $detalle->producto;

                // Actualizar la cantidad del lote en la tabla lotes
                $lote->cantidad_actual = $lote->cantidad_actual + $detalle->cantidad;
                $lote->save();

                // Registrar o actualiza en la tabla inventario_sucursal_lotes
                $inventario_sucursal_lote = Inventario_Sucursal_Lote::firstOrCreate([
                    'lote_id' => $lote->id,
                    'sucursal_id' => $request->sucursal_id,
                    'cantidad_sucursal' => 0
                ]);
                $inventario_sucursal_lote->cantidad_sucursal = $inventario_sucursal_lote->cantidad_sucursal + $detalle->cantidad;
                $inventario_sucursal_lote->save();

                // Registrar el movimiento en la tabla movimiento_inventarios
                $movimiento_inventario = Movimiento_Inventario::create([
                    'producto_id' => $producto->id,
                    'lote_id' => $lote->id,
                    'sucursal_id' => $request->sucursal_id,
                    'tipo_movimiento' => 'Entrada',
                    'cantidad' => $detalle->cantidad,
                    'fecha' => now()
                ]);
            }

            // Actualiza el estado de la compra
            $compra->estado = 'RECIBIDO';
            $compra->save();
            

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.compras.index')
                ->with('mensaje', 'La compra se finalizo exitosamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al finalizar la compra: " . $e->getMessage());

            return redirect()->route('admin.compras.edit',$compra->id)
                ->with('mensaje', 'Hubo un error al finalizar la compra. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        // Relación con el modelo
        $compra = Compra::with('detalles')->findOrFail($id);

        // Inicia la Transacción
        DB::beginTransaction();

        try
        {
            foreach ($compra->detalles as $detalle)
            {
                // Relacionado con el modelo
                $lote = $detalle->lote;

                $lote->delete();

                $detalle->delete();
            }

            $compra->delete();
        
            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.compras.index')
                ->with('mensaje', 'La compra se elimino exitosamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al eliminar la compra: " . $e->getMessage());

            return redirect()->route('admin.compras.index')
                ->with('mensaje', 'Hubo un error al eliminar la compra. Verifique los datos.')
                ->with('icono', 'error');
        }
    }
}
