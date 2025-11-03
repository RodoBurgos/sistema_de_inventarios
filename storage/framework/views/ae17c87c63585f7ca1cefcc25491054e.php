  

<?php $__env->startSection('css'); ?> 

<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Datos del usuario: <b><?php echo e($usuario->nombre.' '.$usuario->apellido); ?></b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Usuarios</li>
              <li class="breadcrumb-item active">Datos del usuario: <b><?php echo e($usuario->nombre.' '.$usuario->apellido); ?></b></li>
            </ol>
          </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content'); ?> 
    <div class="row">
        <div class="col-md-4"></div>

        <div class="col-md-4">
            <div class="card card-secondary">
              <div class="card-header">
                <h3 class="card-title">Datos registrados</h3>
              </div>
              
              <div class="card-body">
                <strong><i class="fas fa-circle-user mr-1"></i> Rol</strong>
                <p class="text-muted"><?php echo e($usuario->roles->pluck('name')->implode(', ')); ?></p>

                <hr>

                <strong><i class="fas fa-address-card mr-1"></i> Nombre y Apellido</strong>
                <p class="text-muted"><?php echo e($usuario->nombre.' '.$usuario->apellido); ?></p>

                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Dirección</strong>
                <p class="text-muted"><?php echo e($usuario->direccion); ?></p>

                <hr>

                <strong><i class="fas fa-envelope mr-1"></i> Email</strong>

                <p class="text-muted"><?php echo e($usuario->email); ?></p>

                <hr>

                <strong><i class="fas fa-mobile mr-1"></i> Celular</strong>
                <p class="text-muted"><?php echo e($usuario->celular); ?></p>

                <strong><i class="fas fa-mars mr-1"></i> Sexo</strong>
                <p class="text-muted"><?php echo e($usuario->sexo); ?></p>

                <div class="row text-center">
                    <div class="col-md-12">
                        <div class="form-group">
                            <a href="<?php echo e(url('/admin/usuarios')); ?>" class="btn btn-secondary">Volver</a>
                        </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('js'); ?> 
    
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/usuarios/show.blade.php ENDPATH**/ ?>