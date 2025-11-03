@extends('adminlte::page')

@section('css')
    <style>
      .zoomP{
        /* Aumentamos la anchura y altura durante 2 segundos*/
        transition: width 1.1s, height 1.1s, transform 1.1s;
        -moz-transition: width 1.1s, height 1.1s -moz-transform 1.1s;
        -webkit-transition: width 1.1s, height 1.1s, -webkit-transform 1.1s;
        -o-transition: width 1.1s, height 1.1s, -o-transform 1.1s;
        border: 1px solid #c0c0c0;
        box-shadow: #c0c0c0 0px 5px 5px 0px;
      }

      .zoomP:hover{
        /* Transformamos el elemento al pasar el mouse x encima al doble de su tamaño con scale(2)*/
        transform: scale(1.05);
        -webkit-transform: scale(1.05);
      }

      .chart-canvas {
        max-height: 300px;
        height: 300px;
        }
    </style>
@stop

@section('content_header')
    <h1></h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/roles')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/roles.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Roles</span>
                    <span class="info-box-number">{{$total_roles}} Roles</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/usuarios')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/usuarios.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Usuarios</span>
                    <span class="info-box-number">{{$total_usuarios}} Usuarios</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/sucursales')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/sucursales.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Sucursales</span>
                    <span class="info-box-number">{{$total_sucursales}} Sucursales</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/categorias')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/categorias.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Categorías</span>
                    <span class="info-box-number">{{$total_categorias}} Categorías</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/productos')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/productos.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Productos</span>
                    <span class="info-box-number">{{$total_productos}} Productos</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/proveedores')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/proveedores.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Proveedores</span>
                    <span class="info-box-number">{{$total_proveedores}} Proveedores</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/compras')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/compras.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Compras</span>
                    <span class="info-box-number">{{$total_compras}} Compras</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{url('admin/lotes')}}" class="info-box-icon bg-info">
                    <img src="{{asset('storage/imagenes/notificaciones.gif')}}" width="100%" alt="imagen">
                </a>

                <div class="info-box-content">
                    <span class="info-box-text">Lotes</span>
                    <span class="info-box-number">{{$total_lotes_vencidos}} Lotes</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-purple">
                <div class="card-header">
                    <h3 class="card-title">Compras por mes</h3>
                </div>
                
                <div class="card-body" style="display: block;">
                    <!-- Gráfico de compras mensuales -->
                    <div class="w-full max-w-3xl mx-auto my-6">
                        <canvas id="graficoCompras" class="chart-canvas"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-purple">
                <div class="card-header">
                    <h3 class="card-title">Estados de lotes</h3>
                </div>
                
                <div class="card-body" style="display: block;">
                    <!-- Gráfico de lotes por estado -->
                    <div class="w-full max-w-3xl mx-auto my-6">
                        <canvas id="graficoLotes" class="chart-canvas"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop

@section('js')
    <!-- Cargamos Chart.js desde CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Gráfico de compras mensuales
    const ctxCompras = document.getElementById('graficoCompras').getContext('2d');
    new Chart(ctxCompras, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Compras por mes',
                data: @json($data),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Gráfico de lotes por estado
    const ctxLotes = document.getElementById('graficoLotes').getContext('2d');
    new Chart(ctxLotes, {
        type: 'doughnut',
        data: {
            labels: ['Vencidos', 'Por vencer', 'Vigentes'],
            datasets: [{
                data: [{{ $vencidos }}, {{ $porVencer }}, {{ $vigentes }}],
                backgroundColor: ['#ef4444', '#facc15', '#22c55e'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>

@stop