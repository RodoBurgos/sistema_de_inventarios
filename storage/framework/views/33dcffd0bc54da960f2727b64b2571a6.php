  

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Nueva Compra</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Compras</li>
              <li class="breadcrumb-item active">Nueva Compra</li>
            </ol>
          </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content'); ?> 
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-purple">
                <div class="card-header">
                    <h3 class="card-title">Paso 1 | Complete los datos</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="<?php echo e(url('/admin/compras/create')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for=""><i class="fas fa-users"></i> Seleccione un proveedor <b style="color: red;">*</b></label>
                                    <select id="proveedor_id" name="proveedor_id" class="form-control select2" style="width: 100%;">
                                        <option value="">Buscar un proveedor</option>
                                        <?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proveedor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($proveedor->id); ?>"><?php echo e($proveedor->apellido.' '.$proveedor->nombre.' -- '.$proveedor->empresa); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['proveedor_id'];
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Fecha de la compra <b style="color: red;">*</b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-days"></i></span>
                                            </div>
                                            <input type="date" name="fecha_compra" value="<?php echo e(\Carbon\Carbon::now()->toDateString()); ?>" class="form-control">
                                        </div>
                                    </div>
                                    <?php $__errorArgs = ['fecha_compra'];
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Observaciones</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                            </div>
                                            <input type="text" name="observaciones" value="<?php echo e(old('observaciones')); ?>" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="<?php echo e(url('/admin/compras')); ?>" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn bg-purple text-white">
                                        <i class="fa-solid fa-floppy-disk"></i> Registrar compra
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
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/compras/create.blade.php ENDPATH**/ ?>