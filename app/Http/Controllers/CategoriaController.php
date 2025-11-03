<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::select('id', 'nombre', 'descripcion')
            ->orderBy('nombre', 'asc')
            ->get();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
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
                'nombre' => 'required|unique:categorias,nombre',
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $descripcion_mayuscula = strtoupper($request->descripcion);

            // Registra en la tabla Categorías
            $categoria = new Categoria();
            $categoria->nombre = $nombre_mayuscula;
            $categoria->descripcion = $descripcion_mayuscula;
            $categoria->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'Se registró la categoría correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear la categoría: " . $e->getMessage());

            return redirect()->route('admin.categorias.create')
                ->with('mensaje', 'Hubo un error al registrar la categoría. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function edit($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $categoria = Categoria::findOrFail($id_desencriptado);

        return view('admin.categorias.edit',compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        try
        {
            // Desencripta el ID
            $id_desencriptado = Crypt::decrypt($id);

            // Inicia la Transacción
            DB::beginTransaction();
            
            $request->validate([
                'nombre' => 'required|unique:categorias,nombre,'.$id_desencriptado,
            ]);
            
            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $descripcion_mayuscula = strtoupper($request->descripcion);
            
            // Actualiza la categoría
            $categoria = Categoria::findOrFail($id_desencriptado);
            $categoria->nombre = $nombre_mayuscula;
            $categoria->descripcion = $descripcion_mayuscula;
            $categoria->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'Se actualizo la categoría correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar la categoría: " . $e->getMessage());

            return redirect()->route('admin.categorias.edit')
                ->with('mensaje', 'Hubo un error al actualizar la categoría. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $categoria = Categoria::findOrFail($id_desencriptado);

        // Verificar si está relacionado con la tabla productos
        $relacionado = DB::table('productos')
            ->where('categoria_id', $categoria->id)
            ->exists();

        if ($relacionado)
        {
            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'No se puede eliminar la categoría porque tiene uno o varios productos.')
                ->with('icono', 'error');
        }

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Elimina la categoría
            $categoria->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'La categoría se eliminó correctamente')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar la categoría: ' . $e->getMessage());

            return redirect()->route('admin.categorias.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar la categoría.')
                ->with('icono', 'warning');
        }
    }
}
