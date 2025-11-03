@extends('adminlte::page')

@section('css')
    
@endsection

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Asignar permisos al: <b>{{$rol->name}}</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Roles</li>
                <li class="breadcrumb-item active">Asignar permisos al: <b>{{$rol->name}}</b></li>
            </ol>
        </div>
        </div>
    </div>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Listado de permisos</h3>
              </div>
              
              <div class="card-body">
                <form action="{{url('/admin/roles/asignar/'.Crypt::encrypt($rol->id))}}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                @foreach ($permisos as $modulo => $grupo_permisos)
                                    <div class="col-md-4">
                                        <h3>{{$modulo}}</h3>
                                        @foreach ($grupo_permisos as $permiso)
                                            <div class="form-check">
                                                <input type="checkbox" name="permisos[]" value="{{$permiso->id}}" class="form-check-input"
                                                    {{$rol->hasPermissionTo($permiso->name) ? 'checked' : ''}}>
                                                <label for="" class="form-check-label">{{$permiso->name}}</label>
                                            </div>
                                        @endforeach
                                        <br>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{url('/admin/roles')}}" class="btn btn-secondary"><i class="bi bi-x-lg"></i> Cancelar</a>
                                <button type="submit" class="btn btn-info"><i class="fas fa-save"></i> Asignar rol</button>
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