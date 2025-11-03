@extends('adminlte::page')  

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Modificar Sucursal</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Sucursales</li>
              <li class="breadcrumb-item active">Modificar Sucursal</li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="{{url('/admin/sucursales/'.Crypt::encrypt($sucursal->id))}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Nombre de la sucursal <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="{{$sucursal->nombre}}" class="form-control" placeholder="Ingrese un nombre de la sucursal">
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Teléfono <b style="color: red;">*</b></label>
                                    <input type="text" name="telefono" value="{{$sucursal->telefono}}" class="form-control" placeholder="Ingrese un número de teléfono">
                                    @error('telefono')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Dirección <b style="color: red;">*</b></label>
                                    <input type="text" name="direccion" value="{{$sucursal->direccion}}" class="form-control" placeholder="Ingrese una dirección">
                                    @error('direccion')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Estado <b style="color: red;">*</b></label>
                                    <select name="estado" class="form-control">
                                        @if ($sucursal->estado == 1)
                                            <option value="">Seleccione un estado</option>
                                            <option value="1" selected>ACTIVO</option>
                                            <option value="0">INACTIVO</option> 
                                        @else
                                            <option value="">Seleccione un estado</option>
                                            <option value="1">ACTIVO</option>
                                            <option value="0" selected>INACTIVO</option> 
                                        @endif
                                    </select>
                                    @error('estado')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/sucursales')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-floppy-disk"></i> Actualizar sucursal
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

@stop 

@section('js') 
    
@stop 