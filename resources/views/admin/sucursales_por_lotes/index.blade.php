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
    </style>
@stop

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Inventario de Sucursales por Lotes</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Inventario de Sucursales por Lotes</li>
            </ol>
          </div>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        @foreach ($sucursales as $sucursal) 
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <a href="{{url('admin/sucursales_por_lotes/mostrar_inventario_por_sucursal/'.$sucursal->id)}}" class="info-box-icon bg-info">
                        <img src="{{asset('storage/imagenes/tienda_ropa.gif')}}" width="100%" alt="imagen">
                    </a>

                    <div class="info-box-content">
                        <span class="info-box-text">Sucursal {{$sucursal->nombre}}</span>
                        <span class="info-box-number">{{$sucursal->total_inventario}} Productos en stock</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@stop

@section('js')
    
@stop