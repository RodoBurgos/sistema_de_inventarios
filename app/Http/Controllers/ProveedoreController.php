<?php

namespace App\Http\Controllers;

use App\Models\Proveedore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class ProveedoreController extends Controller
{
    public function index()
    {
        return view('admin.proveedores.index');
    }

    public function listado_proveedores(Request $request)
    {
        // Construye la consulta
        $query = Proveedore::select('id','empresa','nombre','apellido','direccion','celular','telefono','email')
            ->orderBy('empresa', 'asc')
            ->orderBy('apellido', 'asc');

        // Aplica filtro de búsqueda si el usuario ingresó texto en el buscador de DataTables
        if ($request->has('search') && $request->search['value'])
        {
            $buscar = $request->search['value'];

            $query->where(function ($q) use ($buscar)
            {
                $q->where('empresa', 'like', "%{$buscar}%") // Busca por empresa
                ->orWhere('apellido', 'like', "%{$buscar}%"); // O por apellido
            });
        }

        //  Calcula el total de registros después del filtro
        $total = $query->count();

        // Aplica paginación manual según lo que DataTables solicita
        $proveedores = $query
            ->skip($request->start)
            ->take($request->length)
            ->get()
            ->map(function ($proveedor)
            {
                return [
                    'id' => $proveedor->id,
                    'empresa' => $proveedor->empresa,
                    'nombre' => $proveedor->apellido.' - '.$proveedor->nombre,
                    'direccion' => $proveedor->direccion,
                    'celular' => $proveedor->celular,
                    'telefono' => $proveedor->telefono,
                    'email' => $proveedor->email,
                    'id_encriptado' => Crypt::encrypt($proveedor->id)
                ];
            });

        // Devuelve los datos en formato JSON que DataTables espera
        return response()->json([
            'data' => $proveedores, // Registros a mostrar en la tabla
            'recordsTotal' => $total, // Total de registros sin filtro
            'recordsFiltered' => $total // Total de registros después del filtro
        ]);
    }

    public function create()
    {
        return view('admin.proveedores.create');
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
                'empresa'   => 'required|string|max:255',
                'nombre'    => 'required|string|max:100',
                'apellido'  => 'required|string|max:100',
                'direccion' => 'required|string|max:255',
                'celular'   => 'required|regex:/^[0-9]+$/|digits_between:7,20|unique:proveedores,celular',
                'telefono'  => 'required|regex:/^[0-9]+$/|digits_between:7,20',
                'email'     => 'required|email|max:255|unique:proveedores,email',
            ]);

            // Convertir a mayúsculas
            $empresa_mayuscula = strtoupper($request->empresa);
            $nombre_mayuscula = strtoupper($request->nombre);
            $apellido_mayuscula = strtoupper($request->apellido);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Registra en la tabla Proveedores
            $Proveedor = new Proveedore();
            $Proveedor->empresa = $empresa_mayuscula;
            $Proveedor->nombre = $nombre_mayuscula;
            $Proveedor->apellido = $apellido_mayuscula;
            $Proveedor->direccion = $direccion_mayuscula;
            $Proveedor->celular = $request->celular;
            $Proveedor->telefono = $request->telefono;
            $Proveedor->email = $request->email;
            $Proveedor->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.proveedores.index')
                ->with('mensaje', 'Se registró al proveedor correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear al proveedor: " . $e->getMessage());

            return redirect()->route('admin.proveedores.create')
                ->with('mensaje', 'Hubo un error al registrar al proveedor. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $proveedor = Proveedore::findOrFail($id_desencriptado);

        return view('admin.proveedores.show',compact('proveedor'));
    }

    public function edit($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $proveedor = Proveedore::findOrFail($id_desencriptado);

        return view('admin.proveedores.edit',compact('proveedor'));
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
                'empresa'   => 'required|string|max:255',
                'nombre'    => 'required|string|max:100',
                'apellido'  => 'required|string|max:100',
                'direccion' => 'required|string|max:255',
                'celular'   => 'required|regex:/^[0-9]+$/|digits_between:7,20|unique:proveedores,celular,'.$id_desencriptado,
                'telefono'  => 'required|regex:/^[0-9]+$/|digits_between:7,20',
                'email'     => 'required|email|max:255|unique:proveedores,email,'.$id_desencriptado,
            ]);

            // Convertir a mayúsculas
            $empresa_mayuscula = strtoupper($request->empresa);
            $nombre_mayuscula = strtoupper($request->nombre);
            $apellido_mayuscula = strtoupper($request->apellido);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Actualiza al Proveedor
            $Proveedor = Proveedore::findOrFail($id_desencriptado);
            $Proveedor->empresa = $empresa_mayuscula;
            $Proveedor->nombre = $nombre_mayuscula;
            $Proveedor->apellido = $apellido_mayuscula;
            $Proveedor->direccion = $direccion_mayuscula;
            $Proveedor->celular = $request->celular;
            $Proveedor->telefono = $request->telefono;
            $Proveedor->email = $request->email;
            $Proveedor->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.proveedores.index')
                ->with('mensaje', 'Se actualizo al proveedor correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar al proveedor: " . $e->getMessage());

            return redirect()->route('admin.proveedores.edit')
                ->with('mensaje', 'Hubo un error al actualizar al proveedor. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        // Desencripta el ID
        $id_desencriptado = Crypt::decrypt($id);

        $proveedor = Proveedore::findOrFail($id_desencriptado);

        // Verificar si está relacionado con la tabla compras
        $relacionado = DB::table('compras')
            ->where('proveedor_id', $proveedor->id)
            ->exists();

        if ($relacionado)
        {
            return redirect()->route('admin.proveedores.index')
                ->with('mensaje', 'No se puede eliminar el proveedor porque esta en una o varias compra.')
                ->with('icono', 'error');
        }

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Elimina la proveedor
            $proveedor->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.proveedores.index')
                ->with('mensaje', 'El proveedor se eliminó correctamente')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar al proveedor: ' . $e->getMessage());

            return redirect()->route('admin.proveedores.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar al proveedor.')
                ->with('icono', 'warning');
        }
    }
}
