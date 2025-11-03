<!-- Pasamos las variables que creamos en App/Livewire/Admin/Compras/ItemsCompra.php 
    esto lo pasamos con wire:model='nombre de la variable'
-->
<div>
    <div class="row">
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="">Producto <b style="color: red;">*</b></label>
                        <select name="" wire:model.live='productoId' class="form-control">
                            <option value="">Seleccione un producto</option>
                            <!-- __BLOCK__ --><?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($producto->id); ?>"><?php echo e($producto->codigo . ' -- ' . $producto->nombre); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <!-- __ENDBLOCK__ -->
                        </select>
                        <!-- __BLOCK__ --><?php $__errorArgs = ['productoId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small style="color: red;"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <!-- __ENDBLOCK__ -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Lote <b style="color: red;">*</b></label>
                        <input type="text" name="" wire:model='codigoLote' class="form-control">
                        <!-- __BLOCK__ --><?php $__errorArgs = ['codigoLote'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small style="color: red;"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <!-- __ENDBLOCK__ -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Cantidad <b style="color: red;">*</b></label>
                        <input type="number" name="" wire:model='cantidad' style="text-align: center;" class="form-control">
                        <!-- __BLOCK__ --><?php $__errorArgs = ['cantidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small style="color: red;"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <!-- __ENDBLOCK__ -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Precio Compra <b style="color: red;">*</b></label>
                        <input type="text" name="" wire:model='precioCompra' style="text-align: center;" class="form-control">
                        <!-- __BLOCK__ --><?php $__errorArgs = ['precioCompra'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small style="color: red;"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <!-- __ENDBLOCK__ -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Precio Venta <b style="color: red;">*</b></label>
                        <input type="text" name="" wire:model='precioVenta' style="text-align: center;" class="form-control">
                        <!-- __BLOCK__ --><?php $__errorArgs = ['precioVenta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small style="color: red;"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <!-- __ENDBLOCK__ -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Fecha de vencimiento</label>
                        <input type="date" name="" wire:model='fechaVencimiento' class="form-control">
                        <!-- __BLOCK__ --><?php $__errorArgs = ['fechaVencimiento'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small style="color: red;"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <!-- __ENDBLOCK__ -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div style="margin-top: 32px;">
                            <button class="btn btn-primary btn-block" wire:click="agregar_items">Agregar</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-8">
            <?php if($compra->detalles->count() > 0): ?>
                <h3>Productos de la compra</h3>
                <table class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <tr>
                            <th class="text-center">Nº</th>
                            <th>Producto</th>
                            <th class="text-center">Lote</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-center">Precio Unitario</th>
                            <th class="text-center">Sub Total</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- __BLOCK__ --><?php $__currentLoopData = $compra->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($detalle->producto->nombre); ?></td>
                                <td class="text-center"><?php echo e($detalle->lote->codigo_lote); ?></td>
                                <td class="text-center"><?php echo e($detalle->cantidad); ?></td>
                                <td class="text-center">$<?php echo e(number_format($detalle->precio_unitario, 2, ',', '.')); ?></td>
                                <td class="text-center">$<?php echo e(number_format($detalle->sub_total, 2, ',', '.')); ?></td>
                                <td class="text-center">
                                    <button type="button" wire:click="borrar_items(<?php echo e($detalle->id); ?>)" class="btn btn-outline-danger btn-xs" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <!-- __ENDBLOCK__ -->

                        <tr>
                            <td colspan="5" style="text-align: right;"><strong>Total de la Compra:</strong></td>
                            <td class="text-center"><strong>$<?php echo e(number_format($totalCompra, 2, ',', '.')); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay productos en esta compra</p>
            <?php endif; ?> <!-- __ENDBLOCK__ -->
        </div>
    </div>

    <!-- Muestra el mensaje que enviamos del ItemsCompra.php -->
    <div x-data x-on:mostrar-alerta.window="Swal.fire({
            icon: $event.detail.icono,
            title: $event.detail.mensaje,
            showConfirmButton: false,
            timer: 2000
        })">
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/livewire/admin/compras/items-compra.blade.php ENDPATH**/ ?>