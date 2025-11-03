  

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Datos del proveedor: <b><?php echo e($proveedor->apellido.' '.$proveedor->nombre); ?></b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Proveedores</li>
              <li class="breadcrumb-item active">Datos del proveedor: <b><?php echo e($proveedor->apellido.' '.$proveedor->nombre); ?></b></li>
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
                    <h3 class="card-title">Datos registrados</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Empresa</label>
                                    <input type="text" value="<?php echo e($proveedor->empresa); ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del proveedor</label>
                                    <input type="text" value="<?php echo e($proveedor->nombre); ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Apellido del proveedor</label>
                                    <input type="text" value="<?php echo e($proveedor->apellido); ?>" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Celular</label>
                                    <input type="text" value="<?php echo e($proveedor->celular); ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Teléfono</label>
                                    <input type="text" value="<?php echo e($proveedor->telefono); ?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="text" value="<?php echo e($proveedor->email); ?>" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Dirección</label>
                                    <input type="text" value="<?php echo e($proveedor->direccion); ?>" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row text-center">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="<?php echo e(url('/admin/proveedores')); ?>" class="btn btn-secondary">Volver</a>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

 

<?php $__env->startSection('css'); ?> 

<?php $__env->stopSection(); ?> 

<?php $__env->startSection('js'); ?> 
    
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/proveedores/show.blade.php ENDPATH**/ ?>