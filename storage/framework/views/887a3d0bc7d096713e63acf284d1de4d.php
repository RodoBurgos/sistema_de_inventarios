

<?php $__env->startSection('css'); ?>
    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Asignar permisos al: <b><?php echo e($rol->name); ?></b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Roles</li>
                <li class="breadcrumb-item active">Asignar permisos al: <b><?php echo e($rol->name); ?></b></li>
            </ol>
        </div>
        </div>
    </div>
    <hr>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Listado de permisos</h3>
              </div>
              
              <div class="card-body">
                <form action="<?php echo e(url('/admin/roles/asignar/'.Crypt::encrypt($rol->id))); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <?php $__currentLoopData = $permisos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modulo => $grupo_permisos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-4">
                                        <h3><?php echo e($modulo); ?></h3>
                                        <?php $__currentLoopData = $grupo_permisos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permiso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="form-check">
                                                <input type="checkbox" name="permisos[]" value="<?php echo e($permiso->id); ?>" class="form-check-input"
                                                    <?php echo e($rol->hasPermissionTo($permiso->name) ? 'checked' : ''); ?>>
                                                <label for="" class="form-check-label"><?php echo e($permiso->name); ?></label>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <br>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="<?php echo e(url('/admin/roles')); ?>" class="btn btn-secondary"><i class="bi bi-x-lg"></i> Cancelar</a>
                                <button type="submit" class="btn btn-info"><i class="fas fa-save"></i> Asignar rol</button>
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
    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/roles/asignar.blade.php ENDPATH**/ ?>