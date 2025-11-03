@extends('adminlte::page')  

@section('css') 

@stop 

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Usuario: <b>{{ Auth::user()->nombre.' '.Auth::user()->apellido }}</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home')}}">Inicio</a></li>
              <li class="breadcrumb-item active">Usuario: <b>{{ Auth::user()->nombre.' '.Auth::user()->apellido }}</b></li>
            </ol>
          </div>
        </div>
    </div>
@stop 

@section('content') 
    <div class="row">
        <div class="col-md-3"></div>

        <div class="col-md-6">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Datos registrados</h3>
              </div>
              
              <div class="card-body">
                <div class="text-center">
                    @if (Auth::user()->sexo == 'MASCULINO')
                        <img class="profile-user-img img-fluid img-circle" src="{{asset('storage/perfil/hombre.jpg')}}"  alt="User hombre">
                    @elseif (Auth::user()->sexo == 'FEMENINO')
                        <img class="profile-user-img img-fluid img-circle" src="{{asset('storage/perfil/mujer.jpg')}}"  alt="User mujer">
                    @else
                        <img class="profile-user-img img-fluid img-circle" src="{{asset('storage/perfil/otro.png')}}"  alt="User otro">
                    @endif
                </div>
                
                <div class="text-center">
                    <button type="button" class="btn btn-outline-success px-2 py-1" data-toggle="modal" data-target="#modal-editar-perfil" style="font-size: 0.7rem;" title="Editar perfil">
                        <i class="fas fa-pencil"></i>
                    </button>
                    <button class="btn btn-outline-warning px-2 py-1" data-toggle="modal" data-target="#modal-editar-contrasena" style="font-size: 0.7rem;" title="Cambiar contraseña">
                        <i class="fas fa-lock"></i>
                    </button>
                </div>


                <strong><i class="fas fa-circle-user mr-1"></i> Rol</strong>
                <p class="text-muted">{{ Auth::user()->roles->pluck('name')->implode(', ') }}</p>

                <hr>

                <strong><i class="fas fa-address-card mr-1"></i> Nombre y Apellido</strong>
                <p class="text-muted">{{ Auth::user()->nombre.' '.Auth::user()->apellido }}</p>

                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Dirección</strong>
                <p class="text-muted">{{ Auth::user()->direccion }}</p>

                <hr>

                <strong><i class="fas fa-envelope mr-1"></i> Email</strong>

                <p class="text-muted">{{ Auth::user()->email }}</p>

                <hr>

                <strong><i class="fas fa-mobile mr-1"></i> Celular</strong>
                <p class="text-muted">{{ Auth::user()->celular }}</p>

                <hr>

                <strong><i class="fas fa-mars mr-1"></i> Sexo</strong>
                <p class="text-muted">{{ Auth::user()->sexo }}</p>

              </div>
            </div>
        </div>
    </div>

    <!-- Modal editar perfil -->
    <div class="modal fade" id="modal-editar-perfil" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white"">
                    <h5 class="modal-title" id="exampleModalLabel">Modificar datos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.usuarios.actualizar_perfil')}}" method="post">
                        @csrf
                        <input type="text" name="id" value="{{ Auth::user()->id }}" hidden>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre del usuario <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="{{Auth::user()->nombre}}" class="form-control">
                                    @error('nombre')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Apellido del usuario <b style="color: red;">*</b></label>
                                    <input type="text" name="apellido" value="{{Auth::user()->apellido}}" class="form-control">
                                    @error('apellido')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Dirección <b style="color: red;">*</b></label>
                                    <input type="text" name="direccion" value="{{Auth::user()->direccion}}" class="form-control">
                                    @error('direccion')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Email <b style="color: red;">*</b></label>
                                    <input type="email" name="email" value="{{Auth::user()->email}}" class="form-control">
                                    @error('email')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Celular <b style="color: red;">*</b></label>
                                    <input type="text" name="celular" value="{{Auth::user()->celular}}" class="form-control">
                                    @error('celular')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Sexo <b style="color: red;">*</b></label>
                                    <select name="sexo" class="form-control">
                                        @if (Auth::user()->sexo == 'MASCULINO')
                                            <option value="MASCULINO" selected>MASCULINO</option>
                                            <option value="FEMENINO">FEMENINO</option>
                                            <option value="OTRO">OTRO</option>
                                        @elseif (Auth::user()->sexo == 'FEMENINO')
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

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Actualizar datos</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal editar contraseña -->
    <div class="modal fade" id="modal-editar-contrasena" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white"">
                    <h5 class="modal-title" id="exampleModalLabel">Cambiar contraseña?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.usuarios.actualizar_contrasena')}}" method="post">
                        @csrf
                        <input type="text" name="id" value="{{ Auth::user()->id }}" hidden>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Contraseña actual <b style="color: red;">*</b></label>
                                    <input type="text" name="contrasena_actual" class="form-control">
                                    @error('contrasena_actual', 'contrasena')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nueva contraseña <b style="color: red;">*</b></label>
                                    <input type="text" name="contrasena_nueva" class="form-control">
                                    @error('contrasena_nueva', 'contrasena')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-warning">Actualizar contraseña</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop 

@section('js')
    {{-- Abre el modal editar perfil por si hay errores de validación --}}
    @if ($errors->any())
        <script>
            $(document).ready(function()
            {
                $('#modal-editar-perfil').modal('show');
            });
        </script>
    @endif

    {{-- Abre el modal editar contraseña por si hay errores de validación --}}
    @if ($errors->hasBag('contrasena') && $errors->contrasena->any())
        <script>
            $(document).ready(function() {
                $('#modal-editar-contrasena').modal('show');
            });
        </script>
    @endif
@stop 