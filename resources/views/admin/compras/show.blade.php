@extends('adminlte::page')  

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Datos de la Compra Nº<b>{{$compra->id}}</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Compras</li>
              <li class="breadcrumb-item active">Datos de la Compra Nº<b>{{$compra->id}}</b></li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Detalle de la Compra</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Sucursal</label>
                                <p>{{$sucursal_destino->nombre}}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Proveedor</label>
                                <p>{{$compra->proveedor->nombre.' '.$compra->proveedor->apellido}}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Fecha de la compra</label>
                                <p>{{$compra->fecha_compra}}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Observaciones</label>
                                <p>{{$compra->observaciones}}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Estado de la compra</label>
                                @if ($compra->estado == 'PENDIENTE')
                                    <span class="badge bg-warning">{{$compra->estado}}</span>  
                                @else
                                    <span class="badge bg-success">{{$compra->estado}}</span> 
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Total de la compra</label>
                                <p>${{ number_format($compra->total, 2, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Detalle de productos de la compra</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <table class="table table-striped table-bordered table-hover table-sm">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th class="text-center">Lote</th>
                                <th class="text-center">Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Precio Unitario</th>
                                <th class="text-center">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($compra->detalles as $detalle)
                                <tr>
                                    <td class="text-center">{{$loop->iteration}}</td>
                                    <td class="text-center">{{$detalle->lote->codigo_lote}}</td>
                                    <td>{{$detalle->producto->nombre}}</td>
                                    <td class="text-center">{{$detalle->cantidad}}</td>
                                    <td class="text-center">${{ number_format($detalle->precio_unitario, 2, ',', '.') }}</td>
                                    <td class="text-center">${{ number_format($detalle->sub_total, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    
                    <div class="row text-center">
                        <div class="col-md-12">
                            <a href="{{url('/admin/compras')}}" class="btn btn-secondary">Volver</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop 

@section('css') 
    
@stop 

@section('js') 
    
@stop 