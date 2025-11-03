<?php

namespace App\Http\Controllers;

use App\Models\Sucursale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class SucursaleController extends Controller
{
    public function index()
    {
        $sucursales = Sucursale::select('id','nombre','direccion','telefono','estado')
            ->orderBy('nombre', 'asc')
            ->get();

        return view('admin.sucursales.index',compact('sucursales'));
    }

    public function create()
    {
        return view('admin.sucursales.create');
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
                'nombre' => 'required',
                'direccion' => 'required',
                'telefono' => 'required|string|min:7|regex:/^[0-9]+$/|unique:sucursales,telefono',
                'estado' => 'required'
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Registra en la tabla Sucursales
            $sucursal = new Sucursale();
            $sucursal->nombre = $nombre_mayuscula;
            $sucursal->direccion = $direccion_mayuscula;
            $sucursal->telefono = $request->telefono;
            $sucursal->estado = $request->estado;
            $sucursal->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.sucursales.index')
                ->with('mensaje', 'Se registró la sucursal correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear la sucursal: " . $e->getMessage());

            return redirect()->route('admin.sucursales.create')
                ->with('mensaje', 'Hubo un error al registrar la sucursal. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $sucursal = Sucursale::findOrFail($id_desencriptado);

        return view('admin.sucursales.show',compact('sucursal'));
    }

    public function edit($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $sucursal = Sucursale::findOrFail($id_desencriptado);

        return view('admin.sucursales.edit',compact('sucursal'));
    }

    public function update(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        try
        {
            // Desencripta el ID
            $id_desencriptado = Crypt::decrypt($id);

            // Inicia la Transacción
            DB::beginTransaction();

            $request->validate([
                'nombre' => 'required',
                'direccion' => 'required',
                'telefono' => 'required|string|min:7|regex:/^[0-9]+$/|unique:sucursales,telefono,'.$id_desencriptado,
                'estado' => 'required'
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Actualiza la Sucursal
            $sucursal = Sucursale::findOrFail($id_desencriptado);
            $sucursal->nombre = $nombre_mayuscula;
            $sucursal->direccion = $direccion_mayuscula;
            $sucursal->telefono = $request->telefono;
            $sucursal->estado = $request->estado;
            $sucursal->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.sucursales.index')
                ->with('mensaje', 'Se actualizo la sucursal correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar la sucursal: " . $e->getMessage());

            return redirect()->route('admin.sucursales.edit')
                ->with('mensaje', 'Hubo un error al actualizar la sucursal. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        // Desencripta el ID
        $id_desencriptado = Crypt::decrypt($id);

        $sucursal = Sucursale::findOrFail($id_desencriptado);

        // Verificar si está relacionado con la tabla productos
        $relacionado = DB::table('inventario__sucursal__lotes')
            ->where('sucursal_id', $sucursal->id)
            ->exists();

        if ($relacionado)
        {
            return redirect()->route('admin.sucursales.index')
                ->with('mensaje', 'No se puede eliminar la sucursal porque tiene uno o varios inventarios.')
                ->with('icono', 'error');
        }

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Elimina la sucursal
            $sucursal->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.sucursales.index')
                ->with('mensaje', 'La sucursal se eliminó correctamente')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar la sucursal: ' . $e->getMessage());

            return redirect()->route('admin.sucursales.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar la sucursal.')
                ->with('icono', 'warning');
        }
    }
}
