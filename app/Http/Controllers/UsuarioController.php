<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('roles')->get();

        return view('admin.usuarios.index',compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::orderBy('name','asc')->get();

        return view('admin.usuarios.create',compact('roles'));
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
                'rol_id' => 'required',
                'nombre' => 'required',
                'apellido' => 'required',
                'direccion' => 'required',
                'email' => 'required|unique:users,email',
                'sexo' => 'required',
                'celular' => 'required|string|min:7|regex:/^[0-9]+$/|unique:users,celular',
                'password' => 'required|confirmed|min:6',
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $apellido_mayuscula = strtoupper($request->apellido);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Registra en la tabla usuarios
            $usuario = new User();
            $usuario->nombre = $nombre_mayuscula;
            $usuario->apellido = $apellido_mayuscula;
            $usuario->direccion = $direccion_mayuscula;
            $usuario->email = $request->email;
            $usuario->celular = $request->celular;
            $usuario->sexo = $request->sexo;
            $usuario->password = Hash::make($request->password);
            $usuario->save();

            $usuario->assignRole($request->rol_id);//Asigna el rol al usuario

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Se registró el usuario correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear el usuario: " . $e->getMessage());

            return redirect()->route('admin.usuarios.create')
                ->with('mensaje', 'Hubo un error al registrar el usuario. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $usuario = User::findOrFail($id_desencriptado);

        return view('admin.usuarios.show',compact('usuario'));
    }

    public function edit($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $usuario = User::findOrFail($id_desencriptado);

        $roles = Role::orderBy('name','asc')->get();

        return view('admin.usuarios.edit',compact('usuario','roles'));
    }

    public function update(Request $request, string $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        $id_desencriptado = Crypt::decrypt($id);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            $request->validate([
                'rol_id' => 'required',
                'nombre' => 'required',
                'apellido' => 'required',
                'direccion' => 'required',
                'email' => 'required|unique:users,email,'.$id_desencriptado,
                'sexo' => 'required',
                'celular' => 'required|string|min:7|regex:/^[0-9]+$/|unique:users,celular,'.$id_desencriptado,
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $apellido_mayuscula = strtoupper($request->apellido);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Actualiza en la tabla usuarios
            $usuario = User::findOrFail($id_desencriptado);
            $usuario->nombre = $nombre_mayuscula;
            $usuario->apellido = $apellido_mayuscula;
            $usuario->direccion = $direccion_mayuscula;
            $usuario->email = $request->email;
            $usuario->celular = $request->celular;
            $usuario->sexo = $request->sexo;
            $usuario->save();

            //Sincroniza el nuevo rol del usuario (Revisar en la tabla model_has_roles)
            $usuario->syncRoles($request->rol_id);

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Se actualizó el usuario correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar al usuario: " . $e->getMessage());

            return redirect()->route('admin.usuarios.edit',$id_desencriptado)
                ->with('mensaje', 'Hubo un error al actualizar al usuario. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $id_desencriptado = Crypt::decrypt($id);
        
        try
        {
            $usuario = User::find($id_desencriptado);
            $usuario->delete();

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'El usuario se eliminó correctamente.')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            Log::error('Error al eliminar al usuario: ' . $e->getMessage());

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar al usuario.')
                ->with('icono', 'warning');
        }
    }

    public function mi_perfil()
    {
        try
        {
            // Verifica si el usuario es hombre o mujer
            $response = Http::get('https://api.genderapi.io/api', [
                'name' => Auth::user()->nombre,
                'key' => env('GENDER_API_KEY'),
            ]);

            if ($response->successful() && isset($response['gender']))
            {
                $genero = $response['gender']; // 'male' o 'female'
            } 
            else
            {
                Log::warning('GenderAPI no respondió correctamente: ' . $response->body());
                $genero = 'desconocido';
            }
        } 
        catch (\Exception $e)
        {
            Log::error('Error al consultar GenderAPI: ' . $e->getMessage());
            $genero = 'desconocido';
        }

        return view('admin.usuarios.mi_perfil', compact('genero'));
    }

    public function actualizar_perfil(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            $request->validate([
                'nombre' => 'required',
                'apellido' => 'required',
                'direccion' => 'required',
                'email' => 'required|unique:users,email,'.Auth::user()->id,
                'celular' => 'required|string|min:7|regex:/^[0-9]+$/|unique:users,celular,'.Auth::user()->id,
                'sexo' => 'required'
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $apellido_mayuscula = strtoupper($request->apellido);
            $direccion_mayuscula = strtoupper($request->direccion);

            // Actualiza el usuario logueado
            $usuario = user::findOrFail($request->id);
            $usuario->nombre = $nombre_mayuscula;
            $usuario->apellido = $apellido_mayuscula;
            $usuario->direccion = $direccion_mayuscula;
            $usuario->email = $request->email;
            $usuario->celular = $request->celular;
            $usuario->sexo = $request->sexo;
            $usuario->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.usuarios.mi_perfil')
                ->with('mensaje', 'Se actualizó los datos del usuario correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar los datos del usuario: " . $e->getMessage());

            return redirect()->route('admin.usuarios.mi_perfil')
                ->with('mensaje', 'Hubo un error al actualizar los datos del usuario. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function actualizar_contrasena(Request $request)
    {
        try
        {
            // Inicia la transacción
            DB::beginTransaction();

            $validator = Validator::make($request->all(),
            [
                'contrasena_actual' => 'required',
                'contrasena_nueva' => 'required|min:6',
            ]);

            if ($validator->fails())
            {
                return redirect()->route('admin.usuarios.mi_perfil')
                    ->withErrors($validator, 'contrasena')
                    ->withInput();
            }

            $usuario = User::findOrFail($request->id);

            if (!Hash::check($request->contrasena_actual, $usuario->password))
            {
                return redirect()->route('admin.usuarios.mi_perfil')
                    ->with('mensaje', 'La contraseña actual NO es correcta')
                    ->with('icono', 'error');
            }

            $usuario->password = Hash::make($request->contrasena_nueva);
            $usuario->save();

            // Confirma la transacción
            DB::commit();

            return redirect()->route('admin.usuarios.mi_perfil')
                ->with('mensaje', 'Se actualizó la contraseña correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Vuelva hacia atrás la transacción
            DB::rollBack();
            
            Log::error("Error al actualizar contraseña: " . $e->getMessage());

            return redirect()->route('admin.usuarios.mi_perfil')
                ->with('mensaje', 'Hubo un error al actualizar la contraseña.')
                ->with('icono', 'error');
        }
    }
}
