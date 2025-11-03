@extends('adminlte::page')

@section('css')
    
@stop

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Datos del producto: <b>{{$producto->nombre}}</b></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('/home') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Listado de Productos</li>
                    <li class="breadcrumb-item active">Datos del producto: <b>{{$producto->nombre}}</b></li>
                </ol>
            </div>
        </div>
    </div>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-purple">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>
                </div>

                <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="categoria_id">Categoría</label>
                                            <input type="text" value="{{$producto->categoria->nombre}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Código</label>
                                            <input type="text" value="{{$producto->codigo}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Nombre del producto</label>
                                            <input type="text" value="{{$producto->nombre}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- Campo de descripción con editor enriquecido -->
                                        <div class="form-group">
                                            <label for="descripcion">Descripción</label>
                                            <div class="editor-wrapper">
                                                <textarea class="form-control" disabled>{{ strip_tags($producto->descripcion) }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Stock Mín</label>
                                            <input type="number" value="{{$producto->stock_minimo}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Stock Máx</label>
                                            <input type="number" value="{{$producto->stock_maximo}}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Precio Compra</label>
                                            <input type="text" value="{{$producto->precio_compra}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Precio Venta</label>
                                            <input type="text" value="{{$producto->precio_venta}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Unidad Medida</label>
                                            <input type="text" value="{{$producto->unidad_medida}}" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Estado</label>
                                            @if ($producto->estado == 1)
                                                <input type="text" value="ACTIVO" class="form-control" disabled>
                                            @else
                                                <input type="text" value="INACTIVO" class="form-control" disabled>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Imagen</label>
                                    <center>
                                        <output id="list">
                                            <img src="{{asset('storage/'.$producto->imagen)}}" width="60%" alt="">
                                        </output>
                                    </center>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row text-center">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/productos') }}" class="btn btn-secondary">Volver</a>
                                </div>
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    
@endsection

@section('js')

@stop
