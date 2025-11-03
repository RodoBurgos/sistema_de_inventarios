@extends('adminlte::page')  

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Modificar Usuario</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Usuarios</li>
              <li class="breadcrumb-item active">Modificar Usuario</li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="{{url('/admin/usuarios/'.Crypt::encrypt($usuario->id))}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Seleccione un rol <b style="color: red;">*</b></label>
                                    <select name="rol_id" class="form-control select2" style="width: 100%;">
                                        @foreach ($roles as $rol)
                                            <option value="{{$rol->name}}" {{$rol->name == $usuario->roles->pluck('name')->implode(', ') ? 'selected' : ''}}>
                                                {{$rol->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('rol_id')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del usuario <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="{{$usuario->nombre}}" class="form-control" placeholder="Ingrese un nombre">
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Apellido del usuario <b style="color: red;">*</b></label>
                                    <input type="text" name="apellido" value="{{$usuario->apellido}}" class="form-control" placeholder="Ingrese un apellido">
                                    @error('apellido')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Dirección <b style="color: red;">*</b></label>
                                    <input type="text" name="direccion" value="{{$usuario->direccion}}" class="form-control" placeholder="Ingrese una dirección">
                                    @error('direccion')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Email <b style="color: red;">*</b></label>
                                    <input type="email" name="email" value="{{$usuario->email}}" class="form-control" placeholder="Ingrese un email">
                                    @error('email')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Sexo <b style="color: red;">*</b></label>
                                    <select name="sexo" class="form-control">
                                        @if ($usuario->sexo == 'MASCULINO')
                                            <option value="MASCULINO" selected>MASCULINO</option>
                                            <option value="FEMENINO">FEMENINO</option>
                                            <option value="OTRO">OTRO</option>
                                        @elseif ($usuario->sexo == 'FEMENINO')
                                            <option value="MASCULINO">MASCULINO</option>
                                            <option value="FEMENINO" selected>FEMENINO</option>
                                            <option value="OTRO">OTRO</option>
                                        @else
                                            <option value="MASCULINO">MASCULINO</option>
                                            <option value="FEMENINO">FEMENINO</option>
                                            <option value="OTRO" selected>OTRO</option>
                                        @endif
                                    </select>
                                    @error('sexo')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Celular <b style="color: red;">*</b></label>
                                    <input type="text" name="celular" value="{{$usuario->celular}}" class="form-control" placeholder="Ingrese un número de celular">
                                    @error('celular')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/usuarios')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-floppy-disk"></i> Actualizar usuario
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
@stop 