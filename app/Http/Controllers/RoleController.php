<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();

        return view('admin.roles.index',compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        // Inicia la Transacción
        DB::beginTransaction();

        try
        {
            $request->validate([
                'nombre' => 'required|unique:roles,name',
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);

            // Registra en la tabla roles
            $rol = new Role();
            $rol->name = $nombre_mayuscula;
            $rol->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se registró el rol correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear el rol: " . $e->getMessage());

            return redirect()->route('admin.roles.create')
                ->with('mensaje', 'Hubo un error al registrar el rol. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function edit($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $rol = Role::findOrFail($id_desencriptado);

        return view('admin.roles.edit',compact('rol'));
    }

    public function update(Request $request, $id)
    {
        // Desencripta el ID
        $id_desencriptado = Crypt::decrypt($id);

        // Inicia la Transacción
        DB::beginTransaction();

        try
        {
            $request->validate([
                'nombre' => 'required|unique:roles,name,'.$id_desencriptado,
            ]);
            
            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            
            // Actualiza el rol
            $rol = Role::findOrFail($id_desencriptado);
            $rol->name = $nombre_mayuscula;
            $rol->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se actualizo el rol correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar el rol: " . $e->getMessage());

            return redirect()->route('admin.roles.edit',$id)
                ->with('mensaje', 'Hubo un error al actualizar el rol. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $rol = Role::find($id_desencriptado);

        // Verificar si está relacionado
        $relacionado = DB::table('model_has_roles')
            ->where('role_id', $rol->id)
            ->exists();

        if ($relacionado)
        {
            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'No se puede eliminar el rol porque está asignado a uno o más usuarios.')
                ->with('icono', 'error');
        }

        // Inicia la Transacción
        DB::beginTransaction();

        try
        {
            $rol->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'El rol se eliminó correctamente.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar rol: ' . $e->getMessage());

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar el rol.')
                ->with('icono', 'warning');
        }
    }

    public function asignar($id)
    {
        //Desencripta  el ID
        $id_desencriptado = Crypt::decrypt($id);

        $rol = Role::find($id_desencriptado);

        $permisos = Permission::all()->groupBy(function($permiso)
        {
            if(stripos($permiso->name, 'rol') !== false)
            {
                return 'Roles';
            }
            elseif(stripos($permiso->name, 'usu') !== false)
            {
                return 'Usuarios';
            }
            elseif(stripos($permiso->name, 'sucur') !== false)
            {
                return 'Sucursales';
            }
            elseif(stripos($permiso->name, 'categ') !== false)
            {
                return 'Categorías';
            }
            elseif(stripos($permiso->name, 'produc') !== false)
            {
                return 'Productos';
            }
            elseif(stripos($permiso->name, 'provee') !== false)
            {
                return 'Proveedores';
            }
            elseif(stripos($permiso->name, 'compr') !== false)
            {
                return 'Compras';
            }
            elseif(stripos($permiso->name, 'lote') !== false)
            {
                return 'Lotes';
            }
            elseif(stripos($permiso->name, 'sucursal por lote') !== false)
            {
                return 'Sucursal por lotes';
            }
            elseif(stripos($permiso->name, 'movimien') !== false)
            {
                return 'Historial de movimientos';
            }
        });

        return view('admin.roles.asignar',compact('rol','permisos'));
    }

    public function asignar_permisos(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        //Desencripta  el ID
        $id_desencriptado = Crypt::decrypt($id);

        $request->validate([
            'permisos' => 'required|array'
        ]);

        $rol = Role::find($id_desencriptado);

        // Tabla role_has_permissions
        $rol->permissions()->sync($request->input('permisos'));

        return redirect()->route('admin.roles.index')
            ->with('mensaje','Se asigno los permisos al rol de la manera correcta.')
            ->with('icono', 'success');
    }
}
