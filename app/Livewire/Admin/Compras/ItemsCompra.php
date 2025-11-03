<?php

namespace App\Livewire\Admin\Compras;

use App\Models\Compra;
use App\Models\Detalle_Compra;
use App\Models\Lote;
use App\Models\Producto;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ItemsCompra extends Component
{
    // Creamos variables
    public Compra $compra;

    public $productoId;

    public $cantidad = 1;

    //public $precioUnitario;

    public $precioCompra;

    public $precioVenta;

    public $fechaVencimiento;

    public $codigoLote;

    public $productos;

    public $totalCompra;

    // Este método se ejecuta cuando el componente se carga inicialmente
    public function mount(Compra $compra)
    {
        $this->compra = $compra;

        $this->productos = Producto::all();
        $this->cargar_datos();
    }

    public function cargar_datos()
    {
        // Esto viene del modelo 'detalles.producto','detalles.lote'
        $this->compra->load('detalles.producto','detalles.lote');
        $this->totalCompra = $this->compra->detalles->sum('sub_total');

        // Reiniciar los campos del formulario
        $this->reset(['productoId','cantidad','precioCompra','precioVenta','fechaVencimiento','codigoLote']);
        $this->cantidad = 1;
    }

    protected $rules = [
        'productoId' => 'required',
        'cantidad' => 'required|numeric|min:1',
        //'precioUnitario' => 'required',
        'precioCompra' => 'required',
        'precioVenta' => 'required',
        'fechaVencimiento' => 'nullable',
        'codigoLote' => 'required',
    ];

    // Esta función es para poder cargar el precio_compra y precio_venta si es que el producto ya lo tiene
    public function updatedproductoId($value)
    {
        $producto = Producto::find($value);

        if ($producto)
        {
            $this->precioCompra = $producto->precio_compra;
            $this->precioVenta = $producto->precio_venta;
        }
        else
        {
            $this->reset(['precioCompra','precioVenta']);
        }
    }

    public function agregar_items()
    {
        $this->validate();

        // Inicia la transacción
        DB::beginTransaction();

        try
        {
            // Buscamos el producto
            $producto = Producto::find($this->productoId);
            $loteId = null;

            // Registramos en la tabla Lotes
            $lote = Lote::create([
                'producto_id' => $producto->id,
                'proveedor_id' => $this->compra->proveedor->id,
                'codigo_lote' => $this->codigoLote,
                'fecha_entrada' => now()->toDateString(),
                'fecha_vencimiento' => $this->fechaVencimiento,
                'cantidad_inicial' => 0,
                'cantidad_actual' => 0,
                'precio_compra' => $this->precioCompra,
                'precio_venta' => $this->precioVenta,
                'estado' => true
            ]);

            $loteId = $lote->id;

            // Creación del detalle de compra
            $this->compra->detalles()->create([
                'producto_id' => $producto->id,
                'lote_id' => $loteId,
                'cantidad' => $this->cantidad,
                'precio_unitario' => $this->precioCompra,
                'sub_total' => $this->cantidad * $this->precioCompra
            ]);

            // Recalcular el total de la compra
            $this->compra->total = $this->compra->detalles->sum('sub_total');
            $this->compra->save();

            // Confirma la transacción
            DB::commit();

            $this->cargar_datos();

            // Se envía el mensaje
            $this->dispatch(
                'mostrar-alerta',
                icono: 'success',
                mensaje: 'Producto agregado exitosamente'
            );
        }
        catch (\Exception $e)
        {
            DB::rollBack();

            throw new \Exception('Error al agregar el producto: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.compras.items-compra');
    }

    public function borrar_items($detalleId)
    {
        // Inicia la transacción
        DB::beginTransaction();

        try
        {
            // Busca el lote_id en la tabla detalle_compras
            $detalle = Detalle_Compra::find($detalleId);
            $lote_id = $detalle->lote_id;

            // Ahora eliminamos ese lote
            $lote = Lote::find($lote_id);
            $lote->delete();

            // Ahora eliminamos ese detalle
            $detalle->delete();

            // Recalcular el total de la compra
            $this->compra->total = $this->compra->detalles->sum('sub_total');
            $this->compra->save();

            // Confirma la transacción
            DB::commit();

            $this->cargar_datos();

            // Se envía el mensaje
            $this->dispatch(
                'mostrar-alerta',
                icono: 'success',
                mensaje: 'Producto borrado exitosamente'
            );
        }
        catch (\Exception $e)
        {
            DB::rollBack();

            throw new \Exception('Error al borrar el producto: ' . $e->getMessage());
        }
    }
}
