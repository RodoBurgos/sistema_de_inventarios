

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Compra Nº<?php echo e($compra->id); ?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Compras</li>
              <li class="breadcrumb-item active">Compra Nº<?php echo e($compra->id); ?></li>
            </ol>
          </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content'); ?> 
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Paso 1 | Compra creada</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Proveedor</label>
                                <p><?php echo e($compra->proveedor->nombre.' '.$compra->proveedor->apellido); ?></p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Fecha de la compra</label>
                                <p><?php echo e($compra->fecha_compra); ?></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Observaciones</label>
                                <p><?php echo e($compra->observaciones); ?></p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Estado de la compra</label>
                                <?php if($compra->estado == 'PENDIENTE'): ?>
                                    <span class="badge bg-warning"><?php echo e($compra->estado); ?></span>  
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo e($compra->estado); ?></span> 
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Paso 2 | Agregar productos</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">

                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('admin.compras.items-compra', ['compra' => $compra]);

$__html = app('livewire')->mount($__name, $__params, 'elVXMrG', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                    
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Paso 3 | Finalizar Compra</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form action="<?php echo e(route('admin.compras.finalizar_compra',$compra)); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Seleccione una sucursal <b style="color: red;">*</b></label>
                                    <select id="sucursal_id" name="sucursal_id" class="form-control select2" style="width: 100%;">
                                        <option value="">Buscar un sucursal</option>
                                        <?php $__currentLoopData = $sucursales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sucursal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($sucursal->id); ?>" <?php echo e(old('sucursal_id') == $sucursal->id ? 'selected':''); ?>>
                                                <?php echo e($sucursal->nombre.' -- '.$sucursal->direccion); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['sucursal_id'];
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
                    
                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="<?php echo e(route('admin.compras.enviar_correo',$compra)); ?>" class="btn btn-warning">
                                        <i class="fas fa-envelope"></i> Enviar correo al proveedor
                                    </a>

                                    <button type="submit" class="btn btn-success text-white">
                                        <i class="fa-solid fa-floppy-disk"></i> Finalizar compra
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
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>    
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

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

<?php $__env->stopSection(); ?> 
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/compras/edit.blade.php ENDPATH**/ ?>