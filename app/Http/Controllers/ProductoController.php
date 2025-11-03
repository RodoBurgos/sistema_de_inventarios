<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        return view('admin.productos.index');
    }

    public function listado_productos(Request $request)
    {
        // Construye la consulta base con relación 'categoría'
        $query = Producto::with('categoria:id,nombre') // Carga solo 'id' y 'nombre' de la categoría
            ->select('id','categoria_id','codigo','nombre','descripcion','precio_compra','precio_venta','stock_minimo','stock_maximo','imagen','estado')
            ->orderBy('nombre', 'asc');

        // Aplica filtro de búsqueda si el usuario ingresó texto en el buscador de DataTables
        if ($request->has('search') && $request->search['value'])
        {
            $buscar = $request->search['value'];

            $query->where(function ($q) use ($buscar)
            {
                $q->where('codigo', 'like', "%{$buscar}%") // Busca por código
                ->orWhere('nombre', 'like', "%{$buscar}%"); // O por nombre
            });
        }

        //  Calcula el total de registros después del filtro
        $total = $query->count();

        // Aplica paginación manual según lo que DataTables solicita
        $productos = $query
            ->skip($request->start)
            ->take($request->length)
            ->get()
            ->map(function ($producto)
            {
                return [
                    'id' => $producto->id,
                    'categoria_id' => $producto->categoria_id,
                    'codigo' => $producto->codigo,
                    'nombre' => $producto->nombre.' - '.$producto->descripcion,
                    'precio_compra' => $producto->precio_compra,
                    'precio_venta' => $producto->precio_venta,
                    'stock_minimo' => $producto->stock_minimo,
                    'stock_maximo' => $producto->stock_maximo,
                    'imagen' => url('storage/' . $producto->imagen),
                    'estado' => $producto->estado,
                    'categoria_nombre' =>  $producto->categoria ? $producto->categoria->nombre : 'Sin categoría', // Esto evita errores si no hay categoría
                    'id_encriptado' => Crypt::encrypt($producto->id)
                ];
            });

        // Devuelve los datos en formato JSON que DataTables espera
        return response()->json([
            'data' => $productos, // Registros a mostrar en la tabla
            'recordsTotal' => $total, // Total de registros sin filtro
            'recordsFiltered' => $total // Total de registros después del filtro
        ]);
    }

    public function create()
    {
        $categorias = Categoria::select('id', 'nombre')
            ->orderBy('nombre','asc')
            ->get();

        return view('admin.productos.create',compact('categorias'));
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
                'categoria_id' => 'required',
                'codigo' => 'required|unique:productos,codigo',
                'nombre' => 'required',
                'stock_minimo'=>'required|numeric',
                'stock_maximo'=>'required|numeric',
                'precio_compra'=>'required',
                'precio_venta'=>'required',
                'unidad_medida'=>'required',
                'estado'=>'required',
                'imagen' => 'required|image|mimes:jpg,jpeg,png'
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $descripcion_mayuscula = strtoupper($request->descripcion);

            // Registra en la tabla productos
            $producto = new Producto();
            $producto->categoria_id = $request->categoria_id;
            $producto->codigo = $request->codigo;
            $producto->nombre = $nombre_mayuscula;
            $producto->descripcion = $descripcion_mayuscula;
            $producto->imagen = $request->file('imagen')->store('productos','public');//Crea una carpeta y guarda la imagen
            $producto->precio_compra = $request->precio_compra;
            $producto->precio_venta = $request->precio_venta;
            $producto->stock_minimo = $request->stock_minimo;
            $producto->stock_maximo = $request->stock_maximo;
            $producto->unidad_medida = $request->unidad_medida;
            $producto->estado = $request->estado;
            $producto->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'Se registró el producto correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al crear el producto: " . $e->getMessage());

            return redirect()->route('admin.productos.create')
                ->with('mensaje', 'Hubo un error al registrar el producto. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function show($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $producto = Producto::findOrFail($id_desencriptado);

        return view('admin.productos.show',compact('producto'));
    }

    public function edit($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $producto = Producto::findOrFail($id_desencriptado);

        $categorias = Categoria::select('id', 'nombre')
            ->orderBy('nombre','asc')
            ->get();

        return view('admin.productos.edit',compact('producto','categorias'));
    }


    public function update(Request $request, $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);

        try
        {
            $id_desencriptado = Crypt::decrypt($id);

            // Inicia la Transacción
            DB::beginTransaction();

            $request->validate([
                'categoria_id' => 'required',
                'codigo' => 'required|unique:productos,codigo,'.$id_desencriptado,
                'nombre' => 'required',
                'stock_minimo'=>'required|numeric',
                'stock_maximo'=>'required|numeric',
                'precio_compra'=>'required',
                'precio_venta'=>'required',
                'unidad_medida'=>'required',
                'estado'=>'required',
                'imagen' => 'image|mimes:jpg,jpeg,png'
            ]);

            // Convertir a mayúsculas
            $nombre_mayuscula = strtoupper($request->nombre);
            $descripcion_mayuscula = strtoupper($request->descripcion);

            // Actualiza el producto
            $producto = Producto::findOrFail($id_desencriptado);
            $producto->categoria_id = $request->categoria_id;
            $producto->codigo = $request->codigo;
            $producto->nombre = $nombre_mayuscula;
            $producto->descripcion = $descripcion_mayuscula;
            
            if ($request->hasFile('imagen'))
            {
                Storage::delete('public/' . $producto->imagen);
                $producto->imagen = $request->file('imagen')->store('productos', 'public');
            }

            $producto->precio_compra = $request->precio_compra;
            $producto->precio_venta = $request->precio_venta;
            $producto->stock_minimo = $request->stock_minimo;
            $producto->stock_maximo = $request->stock_maximo;
            $producto->unidad_medida = $request->unidad_medida;
            $producto->estado = $request->estado;
            $producto->save();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'Se actualizo el producto correctamente')
                ->with('icono', 'success');
        }
        catch (QueryException $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error("Error de base de datos al actualizar el producto: " . $e->getMessage());

            return redirect()->route('admin.productos.edit')
                ->with('mensaje', 'Hubo un error al actualizar el producto. Verifique los datos.')
                ->with('icono', 'error');
        }
    }

    public function destroy($id)
    {
        $id_desencriptado = Crypt::decrypt($id);

        $producto = Producto::findOrFail($id_desencriptado);

        // Verificar si está relacionado con la tabla detalle_compras
        $relacionado = DB::table('detalle__compras')
            ->where('producto_id', $producto->id)
            ->exists();

        if ($relacionado)
        {
            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'No se puede eliminar el producto porque esta en una o varias compra.')
                ->with('icono', 'error');
        }

        try
        {
            // Inicia la Transacción
            DB::beginTransaction();

            // Eliminar imagen si existe
            if ($producto->imagen && Storage::disk('public')->exists($producto->imagen))
            {
                Storage::disk('public')->delete($producto->imagen);
            }

            // Elimina el producto
            $producto->delete();

            // Confirma la Transacción
            DB::commit();

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'El producto se eliminó correctamente')
                ->with('icono', 'success');

        }
        catch (\Exception $e)
        {
            // Revierte si hay error de base de datos
            DB::rollBack();

            Log::error('Error al eliminar el producto: ' . $e->getMessage());

            return redirect()->route('admin.productos.index')
                ->with('mensaje', 'Ocurrió un error al intentar eliminar el producto.')
                ->with('icono', 'warning');
        }
    }
}
