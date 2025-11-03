@extends('adminlte::page')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Compra Nº{{$compra->id}}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Compras</li>
              <li class="breadcrumb-item active">Compra Nº{{$compra->id}}</li>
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
                    <h3 class="card-title">Paso 1 | Compra creada</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <div class="row">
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
                        <div class="col-md-3">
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
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Paso 2 | Agregar productos</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">

                    <livewire:admin.compras.items-compra :compra="$compra" />
                    
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Paso 3 | Finalizar Compra</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="{{route('admin.compras.finalizar_compra',$compra)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Seleccione una sucursal <b style="color: red;">*</b></label>
                                    <select id="sucursal_id" name="sucursal_id" class="form-control select2" style="width: 100%;">
                                        <option value="">Buscar un sucursal</option>
                                        @foreach ($sucursales as $sucursal)
                                            <option value="{{ $sucursal->id }}" {{ old('sucursal_id') == $sucursal->id ? 'selected':''}}>
                                                {{$sucursal->nombre.' -- '.$sucursal->direccion}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('sucursal_id')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    
                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{route('admin.compras.enviar_correo',$compra)}}" class="btn btn-warning">
                                        <i class="fas fa-envelope"></i> Enviar correo al proveedor
                                    </a>

                                    <button type="submit" class="btn btn-success text-white">
                                        <i class="fa-solid fa-floppy-disk"></i> Finalizar compra
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css') 
    @livewireStyles    
@stop 
    
@section('js')
    <script>
        $(document).ready(function()
        {
            // Inicializa Select2
            $('.select2').select2({
                theme: 'bootstrap4',
                width: 'resolve' // esto es clave para que respete el ancho del contenedor
            });
        });
    </script>

    @livewireScripts
@stop 