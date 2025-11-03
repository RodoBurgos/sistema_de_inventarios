@extends('adminlte::page')

@section('css')
    
@stop

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Modificar Producto</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('/home') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Listado de Productos</li>
                    <li class="breadcrumb-item active">Modificar Producto</li>
                </ol>
            </div>
        </div>
    </div>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>
                </div>

                <div class="card-body">
                    <form action="{{url('/admin/productos/'.Crypt::encrypt($producto->id))}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="categoria_id">Seleccione una categoría <b style="color: red;">*</b></label>
                                            <select id="categoria_id" name="categoria_id" class="form-control select2" style="width: 100%;">
                                                <option value="">Buscar una categoría</option>
                                                @foreach ($categorias as $categoria)
                                                    <option value="{{$categoria->id}}" {{$producto->categoria_id == $categoria->id ? 'selected':''}}>
                                                        {{$categoria->nombre}}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('categoria_id')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Código <b style="color: red;">*</b></label>
                                            <input type="text" name="codigo" value="{{$producto->codigo}}" class="form-control" placeholder="Ingrese un código">
                                            @error('codigo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Nombre del producto <b style="color: red;">*</b></label>
                                            <input type="text" name="nombre" value="{{$producto->nombre}}" class="form-control" placeholder="Ingrese un nombre">
                                            @error('nombre')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- Campo de descripción con editor enriquecido -->
                                        <div class="form-group">
                                            <div class="form-group">
                                                <label for="descripcion">Descripción</label>
                                                <div class="editor-wrapper">
                                                    <textarea id="descripcion" name="descripcion">{{$producto->descripcion}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Stock Mín <b style="color: red;">*</b></label>
                                            <input type="number" name="stock_minimo" value="{{$producto->stock_minimo}}" class="form-control">
                                            @error('stock_minimo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Stock Máx <b style="color: red;">*</b></label>
                                            <input type="number" name="stock_maximo" value="{{$producto->stock_maximo}}" class="form-control">
                                            @error('stock_maximo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Precio Compra <b style="color: red;">*</b></label>
                                            <input type="text" name="precio_compra" value="{{$producto->precio_compra}}" class="form-control">
                                            @error('precio_compra')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Precio Venta <b style="color: red;">*</b></label>
                                            <input type="text" name="precio_venta" value="{{$producto->precio_venta}}" class="form-control">
                                            @error('precio_venta')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Unidad Medida <b style="color: red;">*</b></label>
                                            <select name="unidad_medida" class="form-control">
                                                @if ($producto->unidad_medida == 'unidad')
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad" selected>Unidad</option>
                                                    <option value="kg">Kg</option>
                                                    <option value="litro">Litro</option>
                                                    <option value="paquete">Paquete</option>
                                                @elseif($producto->unidad_medida == 'kg')
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad">Unidad</option>
                                                    <option value="kg" selected>Kg</option>
                                                    <option value="litro">Litro</option>
                                                    <option value="paquete">Paquete</option>
                                                 @elseif($producto->unidad_medida == 'litro')
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad">Unidad</option>
                                                    <option value="kg">Kg</option>
                                                    <option value="litro" selected>Litro</option>
                                                    <option value="paquete">Paquete</option>
                                                @else
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad">Unidad</option>
                                                    <option value="kg">Kg</option>
                                                    <option value="litro">Litro</option>
                                                    <option value="paquete" selected>Paquete</option>
                                                @endif
                                            </select>
                                            @error('unidad_medida')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Estado <b style="color: red;">*</b></label>
                                            <select name="estado" class="form-control">
                                                @if ($producto->estado == 1)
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
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Seleccione una imagen</label>
                                    <input type="file" name="imagen" id="file" accept=".jpg,.jpeg,.png" class="form-control">
                                    @error('imagen')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                    <center>
                                        <output id="list"><img src="{{asset('storage/'.$producto->imagen)}}" width="60%" alt=""></output>
                                    </center>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <a href="{{ url('/admin/productos') }}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-floppy-disk"></i> Actualizar producto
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
    <style>
        /* Esto es para la descripción */
        .ck.ck-editor {
            width: 100% !important;
        }
        
        .ck-editor__editable {
            width: 100% !important;
            min-height: 300px;
            box-sizing: border-box;
        }
        
        .ck.ck-toolbar {
            flex-wrap: wrap;
        }
        
        @media (max-width: 768px) {
            .ck-editor__editable {
                min-height: 250px;
                padding: 10px;
            }
        }
    </style>
@endsection

@section('js')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        $(document).ready(function() {
            // Inicializa Select2
            $('.select2').select2({
                theme: 'bootstrap4',
                width: 'resolve' // esto es clave para que respete el ancho del contenedor
            });


            // Muestra la imagen que seleccionamos
            function archivo(evt) {
                var files = evt.target.files; //file List objet

                //Obtenemos la imagen del campo "file"
                for (var i = 0, f; f = files[i]; i++) {
                    //solo admitimos imágenes
                    if (!f.type.match('image.*')) {
                        continue;
                    }

                    var reader = new FileReader();

                    reader.onload = (function(theFile) {
                        return function(e) {
                            //insertamos la imagen
                            document.getElementById("list").innerHTML = [
                                '<img class="thumb thumbail" src="', e.target.result,
                                '" width="70%" title="', escape(theFile.name), '"/>'
                            ].join('');
                        };
                    })(f);
                    reader.readAsDataURL(f);
                }
            }
            document.getElementById('file').addEventListener('change', archivo, false);

            // Esto es para la descripción
            ClassicEditor
                .create(document.querySelector('#descripcion'),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                            'link', 'bulletedList', 'numberedList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'blockQuote', 'insertTable', 'mediaEmbed', '|',
                            'undo', 'redo', '|',
                            'fontBackgroundColor', 'fontColor', 'fontSize', 'fontFamily', '|',
                            'code', 'codeBlock', 'htmlEmbed', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'es'
                })
                .then(editor => {
                    // Forzar responsive después de crear el editor
                    const editorEl = editor.ui.view.element;
                    editorEl.style.width = '100%';
                    editorEl.querySelector('.ck-editor__editable').style.width = '100%';
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@stop
