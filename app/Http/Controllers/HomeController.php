<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedore;
use App\Models\Sucursale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\App;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Contadores generales para mostrar en el dashboard
        $total_roles = Role::count();
        $total_usuarios = User::count();
        $total_sucursales = Sucursale::count();
        $total_categorias = Categoria::count();
        $total_productos = Producto::count();
        $total_proveedores = Proveedore::count();
        $total_compras = Compra::count();

        // Pone en español
        App::setLocale('es');
        Carbon::setLocale('es');

        // Contador de lotes vencidos (fecha menor a hoy)
        $total_lotes_vencidos = Lote::where('fecha_vencimiento','<',Carbon::now())->count();

        $comprasRaw = Compra::selectRaw('MONTH(created_at) as mes, COUNT(*) as total')
            ->groupBy('mes')
            ->pluck('total', 'mes');

        // Inicializamos los 12 meses con 0
        $comprasPorMes = collect(range(1, 12))->mapWithKeys(function ($mes) use ($comprasRaw)
        {
            return [$mes => $comprasRaw->get($mes, 0)];
        });

        // Etiquetas con nombres de meses
        $labels = collect(range(1, 12))->map(function ($mes) {
            return ucfirst(Carbon::create()->month($mes)->translatedFormat('F'));
        });

        $data = $comprasPorMes->values();

        $hoy = Carbon::now();

    // Traemos todos los lotes
    $lotes = Lote::all();

    // Clasificamos por estado de vencimiento
    $vencidos = $lotes->filter(fn($l) => Carbon::parse($l->fecha_vencimiento)->isPast())->count();

    $porVencer = $lotes->filter(fn($l) =>
        Carbon::parse($l->fecha_vencimiento)->isFuture() &&
        Carbon::parse($l->fecha_vencimiento)->diffInDays($hoy) <= 20
    )->count();

    $vigentes = $lotes->filter(fn($l) =>
        Carbon::parse($l->fecha_vencimiento)->isFuture() &&
        Carbon::parse($l->fecha_vencimiento)->diffInDays($hoy) > 20
    )->count();

        // Enviamos todo a la vista
        return view('home', compact(
            'total_roles','total_usuarios','total_sucursales','total_categorias','total_productos',
            'total_proveedores','total_compras','total_lotes_vencidos',
            'labels','data','vencidos','porVencer','vigentes'
        ));
    }
}
