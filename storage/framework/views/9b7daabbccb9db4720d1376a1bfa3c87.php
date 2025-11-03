

<?php $__env->startSection('css'); ?>
    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Modificar Producto</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
                    <li class="breadcrumb-item active">Listado de Productos</li>
                    <li class="breadcrumb-item active">Modificar Producto</li>
                </ol>
            </div>
        </div>
    </div>
    <hr>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>
                </div>

                <div class="card-body">
                    <form action="<?php echo e(url('/admin/productos/'.Crypt::encrypt($producto->id))); ?>" method="post" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="categoria_id">Seleccione una categoría <b style="color: red;">*</b></label>
                                            <select id="categoria_id" name="categoria_id" class="form-control select2" style="width: 100%;">
                                                <option value="">Buscar una categoría</option>
                                                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($categoria->id); ?>" <?php echo e($producto->categoria_id == $categoria->id ? 'selected':''); ?>>
                                                        <?php echo e($categoria->nombre); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php $__errorArgs = ['categoria_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Código <b style="color: red;">*</b></label>
                                            <input type="text" name="codigo" value="<?php echo e($producto->codigo); ?>" class="form-control" placeholder="Ingrese un código">
                                            <?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Nombre del producto <b style="color: red;">*</b></label>
                                            <input type="text" name="nombre" value="<?php echo e($producto->nombre); ?>" class="form-control" placeholder="Ingrese un nombre">
                                            <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                                    <textarea id="descripcion" name="descripcion"><?php echo e($producto->descripcion); ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Stock Mín <b style="color: red;">*</b></label>
                                            <input type="number" name="stock_minimo" value="<?php echo e($producto->stock_minimo); ?>" class="form-control">
                                            <?php $__errorArgs = ['stock_minimo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Stock Máx <b style="color: red;">*</b></label>
                                            <input type="number" name="stock_maximo" value="<?php echo e($producto->stock_maximo); ?>" class="form-control">
                                            <?php $__errorArgs = ['stock_maximo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Precio Compra <b style="color: red;">*</b></label>
                                            <input type="text" name="precio_compra" value="<?php echo e($producto->precio_compra); ?>" class="form-control">
                                            <?php $__errorArgs = ['precio_compra'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Precio Venta <b style="color: red;">*</b></label>
                                            <input type="text" name="precio_venta" value="<?php echo e($producto->precio_venta); ?>" class="form-control">
                                            <?php $__errorArgs = ['precio_venta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Unidad Medida <b style="color: red;">*</b></label>
                                            <select name="unidad_medida" class="form-control">
                                                <?php if($producto->unidad_medida == 'unidad'): ?>
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad" selected>Unidad</option>
                                                    <option value="kg">Kg</option>
                                                    <option value="litro">Litro</option>
                                                    <option value="paquete">Paquete</option>
                                                <?php elseif($producto->unidad_medida == 'kg'): ?>
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad">Unidad</option>
                                                    <option value="kg" selected>Kg</option>
                                                    <option value="litro">Litro</option>
                                                    <option value="paquete">Paquete</option>
                                                 <?php elseif($producto->unidad_medida == 'litro'): ?>
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad">Unidad</option>
                                                    <option value="kg">Kg</option>
                                                    <option value="litro" selected>Litro</option>
                                                    <option value="paquete">Paquete</option>
                                                <?php else: ?>
                                                    <option value="">Seleccione una unidad de medida</option>
                                                    <option value="unidad">Unidad</option>
                                                    <option value="kg">Kg</option>
                                                    <option value="litro">Litro</option>
                                                    <option value="paquete" selected>Paquete</option>
                                                <?php endif; ?>
                                            </select>
                                            <?php $__errorArgs = ['unidad_medida'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Estado <b style="color: red;">*</b></label>
                                            <select name="estado" class="form-control">
                                                <?php if($producto->estado == 1): ?>
                                                    <option value="">Seleccione un estado</option>
                                                    <option value="1" selected>ACTIVO</option>
                                                    <option value="0">INACTIVO</option>
                                                <?php else: ?>
                                                    <option value="">Seleccione un estado</option>
                                                    <option value="1">ACTIVO</option>
                                                    <option value="0" selected>INACTIVO</option>
                                                <?php endif; ?>
                                            </select>
                                            <?php $__errorArgs = ['estado'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <small style="color: red"><?php echo e($message); ?></small>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Seleccione una imagen</label>
                                    <input type="file" name="imagen" id="file" accept=".jpg,.jpeg,.png" class="form-control">
                                    <?php $__errorArgs = ['imagen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <small style="color: red"><?php echo e($message); ?></small>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    <center>
                                        <output id="list"><img src="<?php echo e(asset('storage/'.$producto->imagen)); ?>" width="60%" alt=""></output>
                                    </center>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <a href="<?php echo e(url('/admin/productos')); ?>" class="btn btn-secondary">Cancelar</a>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/productos/edit.blade.php ENDPATH**/ ?>