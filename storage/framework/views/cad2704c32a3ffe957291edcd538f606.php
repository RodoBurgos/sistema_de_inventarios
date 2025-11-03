  

<?php $__env->startSection('css'); ?> 

<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Inventario de la Sucursal <b><?php echo e($sucursal->nombre); ?></b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Inventario de la Sucursal <b><?php echo e($sucursal->nombre); ?></b></li>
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
                    <h3 class="card-title">Inventario registrados</h3>
                </div>
                
                <div class="card-body" style="display: block;">
                    <table id="tabla-categorias" class="table table-bordered table-hover table-striped table-sm">
                        <thead>
                            <tr>
                                <th class="text-center">Nº</th>
                                <th class="text-center">Lote</th>
                                <th class="text-center">Proveedor</th>
                                <th class="text-center">Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Fecha de entrada</th>
                                <th class="text-center">Fecha de vencimiento</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                                $contador = 1;
                            ?>
                            <?php $__currentLoopData = $inventario_sucursal_por_lotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="text-center"><?php echo e($contador++); ?></td>
                                    <td class="text-center"><?php echo e($inventario->lote->codigo_lote); ?></td>
                                    <td class=""><?php echo e($inventario->lote->proveedor->nombre.' '.$inventario->lote->proveedor->apellido); ?></td>
                                    <td class=""><?php echo e($inventario->lote->producto->nombre); ?></td>
                                    <td class="text-center"><?php echo e($inventario->cantidad_sucursal); ?></td>
                                    <td class="text-center"><?php echo e($inventario->lote->fecha_entrada); ?></td>
                                    <td class="text-center"><?php echo e($inventario->lote->fecha_vencimiento); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('js'); ?> 
    <script>
        $(document).ready(function ()
        {
            // DataTables
            $('#tabla-categorias').DataTable(
            {
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                responsive: true,
                autoWidth: false,
                "language": {
                        "emptyTable": "No hay información",
                        "info": "Mostrando _START_ de _END_ de _TOTAL_ registros",
                        "infoEmpty": "Mostrando 0 de 0 de 0 registros",
                        "infoFiltered": "(Filtrado de _MAX_ total registros)",
                        "infoPostFix": "",
                        "thousands": ",",
                        "lengthMenu": "Mostrar _MENU_ registros",
                        "loadingRecords": "Cargando...",
                        "processing": "Procesando...",
                        "search": "Buscador:",
                        "zeroRecords": "Sin resultados encontrados",
                        "paginate": {
                            "first": "Primero",
                            "last": "Ultimo",
                            "next": "Siguiente",
                            "previous": "Anterior"
                        }
                },
                dom:
                    "<'row mb-2'<'col-12 text-center'B>>" +  // Botones arriba centrados
                    "<'row mb-2'<'col-md-4'l><'col-md-8'f>>" + // Length y buscador
                    "<'row'<'col-12'tr>>" +
                    "<'row mt-2'<'col-md-5'i><'col-md-7'p>>",
                // buttons: [
                //     {
                //         extend: 'copyHtml5',
                //         text: '<i class="bi bi-clipboard2"></i> Copiar',
                //         className: 'btn btn-outline-secondary btn-sm'
                //     },
                //     {
                //         extend: 'excelHtml5',
                //         text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                //         className: 'btn btn-outline-success btn-sm'
                //     },
                //     {
                //         extend: 'pdfHtml5',
                //         text: '<i class="bi bi-file-earmark-pdf"></i> PDF',
                //         className: 'btn btn-outline-danger btn-sm'
                //     },
                //     {
                //         extend: 'print',
                //         text: '<i class="bi bi-printer"></i> Imprimir',
                //         className: 'btn btn-outline-dark btn-sm'
                //     }
                // ]

                buttons:[
                        // {
                        //     text: '<i class="fas fa-copy"></i> COPIAR',
                        //     extend: 'copy',
                        //     className: 'btn btn-secondary'
                        // },
                        {
                            text: '<i class="fas fa-file-pdf"></i> PDF',
                            extend: 'pdf',
                            className: 'btn btn-danger btn-sm'
                        },
                        // {
                        //     text: '<i class="fas fa-file-csv"></i> CSV',
                        //     extend: 'csv',
                        //     className: 'btn btn-info'
                        // },
                        {
                            text: '<i class="fas fa-file-excel"></i> EXCEL',
                            extend: 'excel',
                            className: 'btn btn-success btn-sm'
                        },
                        {
                            text: '<i class="fas fa-print"></i> IMPRIMIR',
                            extend: 'print',
                            className: 'btn btn-warning btn-sm'
                        },
                    ]
            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');

            // Alerta de mensaje que pregunta si vas a eliminar el registro o no
            $(document).on('submit', '.formulario-eliminar', function (e)
            {
                e.preventDefault();
                Swal.fire({
                    title: '¿Estas seguro?',
                    text: "Esta categoría se eliminara definitivamente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6f42c1',
                    cancelButtonColor: '#6c757d',
                    background: '#f8f9fa',
                    color: '#212529',
                    confirmButtonText: '!Si, eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        this.submit();
                    }
                })
            });
        });
    </script>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/sucursales_por_lotes/mostrar_inventario_por_sucursal.blade.php ENDPATH**/ ?>