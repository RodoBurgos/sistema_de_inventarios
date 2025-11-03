@extends('adminlte::page')  

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Nuevo Rol</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Roles</li>
              <li class="breadcrumb-item active">Nuevo Rol</li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-purple">
                <div class="card-header">
                    <h3 class="card-title">Complete los datos</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="{{url('/admin/roles/create')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre del rol <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="{{old('nombre')}}" class="form-control" placeholder="Ingrese un nombre del rol">
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/roles')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn bg-purple text-white">
                                        <i class="fa-solid fa-floppy-disk"></i> Registrar rol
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