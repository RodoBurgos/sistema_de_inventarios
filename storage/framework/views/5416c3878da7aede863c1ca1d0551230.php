

<?php $__env->startSection('css'); ?>
    <style>
      .zoomP{
        /* Aumentamos la anchura y altura durante 2 segundos*/
        transition: width 1.1s, height 1.1s, transform 1.1s;
        -moz-transition: width 1.1s, height 1.1s -moz-transform 1.1s;
        -webkit-transition: width 1.1s, height 1.1s, -webkit-transform 1.1s;
        -o-transition: width 1.1s, height 1.1s, -o-transform 1.1s;
        border: 1px solid #c0c0c0;
        box-shadow: #c0c0c0 0px 5px 5px 0px;
      }

      .zoomP:hover{
        /* Transformamos el elemento al pasar el mouse x encima al doble de su tamaño con scale(2)*/
        transform: scale(1.05);
        -webkit-transform: scale(1.05);
      }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Inventario de Sucursales por Lotes</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Inventario de Sucursales por Lotes</li>
            </ol>
          </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <?php $__currentLoopData = $sucursales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sucursal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <a href="<?php echo e(url('admin/sucursales_por_lotes/mostrar_inventario_por_sucursal/'.$sucursal->id)); ?>" class="info-box-icon bg-info">
                        <img src="<?php echo e(asset('storage/imagenes/tienda_ropa.gif')); ?>" width="100%" alt="imagen">
                    </a>

                    <div class="info-box-content">
                        <span class="info-box-text">Sucursal <?php echo e($sucursal->nombre); ?></span>
                        <span class="info-box-number"><?php echo e($sucursal->total_inventario); ?> Productos en stock</span>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/sucursales_por_lotes/index.blade.php ENDPATH**/ ?>