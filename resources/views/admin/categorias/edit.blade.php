@extends('adminlte::page')  

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Modificar Categoría</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Categorías</li>
              <li class="breadcrumb-item active">Modificar Categoría</li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="{{url('/admin/categorias/'.Crypt::encrypt($categoria->id))}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre de la categoría <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="{{$categoria->nombre}}" class="form-control" placeholder="Ingrese un nombre de la categoría">
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Descripción</label>
                                    <textarea name="descripcion" class="form-control" cols="5" rows="3" placeholder="Ingrese una descripción de la categoría">{{ $categoria->descripcion }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/categorias')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-floppy-disk"></i> Actualizar categoría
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