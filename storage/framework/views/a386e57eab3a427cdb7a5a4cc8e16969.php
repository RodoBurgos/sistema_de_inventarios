  

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Datos de la Compra Nº<b><?php echo e($compra->id); ?></b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Compras</li>
              <li class="breadcrumb-item active">Datos de la Compra Nº<b><?php echo e($compra->id); ?></b></li>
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
                    <h3 class="card-title">Detalle de la Compra</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Sucursal</label>
                                <p><?php echo e($sucursal_destino->nombre); ?></p>
                            </div>
                        </div>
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
                        <div class="col-md-2">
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Total de la compra</label>
                                <p>$<?php echo e(number_format($compra->total, 2, ',', '.')); ?></p>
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
                    <h3 class="card-title">Detalle de productos de la compra</h3>

                    <div class="card-tools">
                        
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <table class="table table-striped table-bordered table-hover table-sm">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th class="text-center">Lote</th>
                                <th class="text-center">Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Precio Unitario</th>
                                <th class="text-center">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__currentLoopData = $compra->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                    <td class="text-center"><?php echo e($detalle->lote->codigo_lote); ?></td>
                                    <td><?php echo e($detalle->producto->nombre); ?></td>
                                    <td class="text-center"><?php echo e($detalle->cantidad); ?></td>
                                    <td class="text-center">$<?php echo e(number_format($detalle->precio_unitario, 2, ',', '.')); ?></td>
                                    <td class="text-center">$<?php echo e(number_format($detalle->sub_total, 2, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <br>
                    
                    <div class="row text-center">
                        <div class="col-md-12">
                            <a href="<?php echo e(url('/admin/compras')); ?>" class="btn btn-secondary">Volver</a>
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
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/compras/show.blade.php ENDPATH**/ ?>