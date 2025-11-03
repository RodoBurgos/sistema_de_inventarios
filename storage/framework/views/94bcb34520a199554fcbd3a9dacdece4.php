  

<?php $__env->startSection('css'); ?> 

<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Usuario: <b><?php echo e(Auth::user()->nombre.' '.Auth::user()->apellido); ?></b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Usuario: <b><?php echo e(Auth::user()->nombre.' '.Auth::user()->apellido); ?></b></li>
            </ol>
          </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content'); ?> 
    <div class="row">
        <div class="col-md-3"></div>

        <div class="col-md-6">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Datos registrados</h3>
              </div>
              
              <div class="card-body">
                <div class="text-center">
                    <?php if(Auth::user()->sexo == 'MASCULINO'): ?>
                        <img class="profile-user-img img-fluid img-circle" src="<?php echo e(asset('storage/perfil/hombre.jpg')); ?>"  alt="User hombre">
                    <?php elseif(Auth::user()->sexo == 'FEMENINO'): ?>
                        <img class="profile-user-img img-fluid img-circle" src="<?php echo e(asset('storage/perfil/mujer.jpg')); ?>"  alt="User mujer">
                    <?php else: ?>
                        <img class="profile-user-img img-fluid img-circle" src="<?php echo e(asset('storage/perfil/otro.png')); ?>"  alt="User otro">
                    <?php endif; ?>
                </div>
                
                <div class="text-center">
                    <button type="button" class="btn btn-outline-success px-2 py-1" data-toggle="modal" data-target="#modal-editar-perfil" style="font-size: 0.7rem;" title="Editar perfil">
                        <i class="fas fa-pencil"></i>
                    </button>
                    <button class="btn btn-outline-warning px-2 py-1" data-toggle="modal" data-target="#modal-editar-contrasena" style="font-size: 0.7rem;" title="Cambiar contraseña">
                        <i class="fas fa-lock"></i>
                    </button>
                </div>


                <strong><i class="fas fa-circle-user mr-1"></i> Rol</strong>
                <p class="text-muted"><?php echo e(Auth::user()->roles->pluck('name')->implode(', ')); ?></p>

                <hr>

                <strong><i class="fas fa-address-card mr-1"></i> Nombre y Apellido</strong>
                <p class="text-muted"><?php echo e(Auth::user()->nombre.' '.Auth::user()->apellido); ?></p>

                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Dirección</strong>
                <p class="text-muted"><?php echo e(Auth::user()->direccion); ?></p>

                <hr>

                <strong><i class="fas fa-envelope mr-1"></i> Email</strong>

                <p class="text-muted"><?php echo e(Auth::user()->email); ?></p>

                <hr>

                <strong><i class="fas fa-mobile mr-1"></i> Celular</strong>
                <p class="text-muted"><?php echo e(Auth::user()->celular); ?></p>

                <hr>

                <strong><i class="fas fa-mars mr-1"></i> Sexo</strong>
                <p class="text-muted"><?php echo e(Auth::user()->sexo); ?></p>

              </div>
            </div>
        </div>
    </div>

    <!-- Modal editar perfil -->
    <div class="modal fade" id="modal-editar-perfil" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white"">
                    <h5 class="modal-title" id="exampleModalLabel">Modificar datos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('admin.usuarios.actualizar_perfil')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="id" value="<?php echo e(Auth::user()->id); ?>" hidden>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre del usuario <b style="color: red;">*</b></label>
                                    <input type="text" name="nombre" value="<?php echo e(Auth::user()->nombre); ?>" class="form-control">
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
                                <div class="form-group">
                                    <label for="">Apellido del usuario <b style="color: red;">*</b></label>
                                    <input type="text" name="apellido" value="<?php echo e(Auth::user()->apellido); ?>" class="form-control">
                                    <?php $__errorArgs = ['apellido'];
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
                                <div class="form-group">
                                    <label for="">Dirección <b style="color: red;">*</b></label>
                                    <input type="text" name="direccion" value="<?php echo e(Auth::user()->direccion); ?>" class="form-control">
                                    <?php $__errorArgs = ['direccion'];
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
                                <div class="form-group">
                                    <label for="">Email <b style="color: red;">*</b></label>
                                    <input type="email" name="email" value="<?php echo e(Auth::user()->email); ?>" class="form-control">
                                    <?php $__errorArgs = ['email'];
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
                                <div class="form-group">
                                    <label for="">Celular <b style="color: red;">*</b></label>
                                    <input type="text" name="celular" value="<?php echo e(Auth::user()->celular); ?>" class="form-control">
                                    <?php $__errorArgs = ['celular'];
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
                                <div class="form-group">
                                    <label for="">Sexo <b style="color: red;">*</b></label>
                                    <select name="sexo" class="form-control">
                                        <?php if(Auth::user()->sexo == 'MASCULINO'): ?>
                                            <option value="MASCULINO" selected>MASCULINO</option>
                                            <option value="FEMENINO">FEMENINO</option>
                                            <option value="OTRO">OTRO</option>
                                        <?php elseif(Auth::user()->sexo == 'FEMENINO'): ?>
                                            <option value="MASCULINO">MASCULINO</option>
                                            <option value="FEMENINO" selected>FEMENINO</option>
                                            <option value="OTRO">OTRO</option>
                                        <?php else: ?>
                                            <option value="MASCULINO">MASCULINO</option>
                                            <option value="FEMENINO">FEMENINO</option>
                                            <option value="OTRO" selected>OTRO</option>
                                        <?php endif; ?>
                                    </select>
                                    <?php $__errorArgs = ['sexo'];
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

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Actualizar datos</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal editar contraseña -->
    <div class="modal fade" id="modal-editar-contrasena" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white"">
                    <h5 class="modal-title" id="exampleModalLabel">Cambiar contraseña?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('admin.usuarios.actualizar_contrasena')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="id" value="<?php echo e(Auth::user()->id); ?>" hidden>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Contraseña actual <b style="color: red;">*</b></label>
                                    <input type="text" name="contrasena_actual" class="form-control">
                                    <?php $__errorArgs = ['contrasena_actual', 'contrasena'];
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
                                <div class="form-group">
                                    <label for="">Nueva contraseña <b style="color: red;">*</b></label>
                                    <input type="text" name="contrasena_nueva" class="form-control">
                                    <?php $__errorArgs = ['contrasena_nueva', 'contrasena'];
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

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-warning">Actualizar contraseña</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('js'); ?>
    
    <?php if($errors->any()): ?>
        <script>
            $(document).ready(function()
            {
                $('#modal-editar-perfil').modal('show');
            });
        </script>
    <?php endif; ?>

    
    <?php if($errors->hasBag('contrasena') && $errors->contrasena->any()): ?>
        <script>
            $(document).ready(function() {
                $('#modal-editar-contrasena').modal('show');
            });
        </script>
    <?php endif; ?>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/usuarios/mi_perfil.blade.php ENDPATH**/ ?>