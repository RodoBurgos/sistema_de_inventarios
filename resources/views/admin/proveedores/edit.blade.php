@extends('adminlte::page')  

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Modificar Proveedor</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Proveedores</li>
              <li class="breadcrumb-item active">Modificar Proveedor</li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="{{url('/admin/proveedores/'.Crypt::encrypt($proveedor->id))}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Empresa <b style="color: red;">*</b></label>
                                    <input type="text" name="empresa" value="{{$proveedor->empresa}}" class="form-control" placeholder="Ingrese una empresa">
                                    @error('empresa')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del proveedor <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="{{$proveedor->nombre}}" class="form-control" placeholder="Ingrese un nombre">
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Apellido del proveedor <b style="color: red;">*</b></label>
                                    <input type="text" name="apellido" value="{{$proveedor->apellido}}" class="form-control" placeholder="Ingrese un apellido">
                                    @error('apellido')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Celular <b style="color: red;">*</b></label>
                                    <input type="text" name="celular" value="{{$proveedor->celular}}" class="form-control" placeholder="Ingrese un número de celular">
                                    @error('celular')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Teléfono</label>
                                    <input type="text" name="telefono" value="{{$proveedor->telefono}}" class="form-control" placeholder="Ingrese un número de teléfono">
                                    @error('telefono')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Email <b style="color: red;">*</b></label>
                                    <input type="email" name="email" value="{{$proveedor->email}}" class="form-control" placeholder="Ingrese un correo electrónico">
                                    @error('email')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Dirección <b style="color: red;">*</b></label>
                                    <input type="text" name="direccion" value="{{$proveedor->direccion}}" class="form-control" placeholder="Ingrese una dirección">
                                    @error('direccion')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/proveedores')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-floppy-disk"></i> Actualizar proveedor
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