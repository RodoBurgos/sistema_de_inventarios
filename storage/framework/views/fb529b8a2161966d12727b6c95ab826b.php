  

<?php $__env->startSection('css'); ?> 
    
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Listado de Lotes</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Lotes</li>
            </ol>
          </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content'); ?> 
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Filtrado por datos</h3>
                </div>
                
                <div class="card-body" style="display: block;">
                    <form id="filtrado-fechas">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Desde</label>
                                    <input type="date" id="fecha_desde" name="fecha_desde" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Hasta</label>
                                    <input type="date" id="fecha_hasta" name="fecha_hasta" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" style="margin-top: 32px;">
                                        <i class="fas fa-search"></i> Filtrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-purple">
                <div class="card-header">
                    <h3 class="card-title">Lotes registrados</h3>
                </div>
                
                <div class="card-body" style="display: block;">
                    <table id="tabla-lotes" class="table table-sm table-hover table-bordered align-middle w-100">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Nº</th>
                                <th>Código de lote</th>
                                <th>Producto</th>
                                <th>Proveedor</th>
                                <th>Fecha de entrada</th>
                                <th>Fecha de vencimiento</th>
                                <th>Días restantes</th>
                                <th>Cantidad actual</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('js'); ?> 
    <script>
    $(document).ready(function()
    {
        let tablaLotes = $('#tabla-lotes').DataTable(
        {
            language: {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ de _END_ de _TOTAL_ Lotes",
                "infoEmpty": "Mostrando 0 de 0 de 0 Lotes",
                "infoFiltered": "(Filtrado de _MAX_ total Lotes)",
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
            serverSide: true,
            processing: true,
            ajax: {
                url: '<?php echo e(route("admin.lotes.listado_lotes")); ?>',
                data: function(d)
                {
                    d.fecha_desde = $('#fecha_desde').val();
                    d.fecha_hasta = $('#fecha_hasta').val();
                }
            },
            columns: [
                {
                    data: 'contador',
                    title: 'Nº',
                    className: 'text-center',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'codigo_lote',
                    className: 'text-center',
                },
                {
                    data: 'producto',
                    //className: 'text-center',
                },
                {
                    data: 'proveedor',
                    //className: 'text-center',
                },
                {
                    data: 'fecha_entrada',
                    className: 'text-center',
                },
                {
                    data: 'fecha_vencimiento',
                    className: 'text-center',
                },
                {
                    data: 'days_to_expire',
                    className: 'text-center',
                },
                {
                    data: 'cantidad_actual',
                    className: 'text-center',
                },
                {
                    data: 'is_expired',
                    title: 'Estado',
                    className: 'text-center',
                    render: function(data, type, row)
                    {
                        // Si el lote ya venció
                        if (data === true)
                        {
                            return '<span class="badge bg-danger">Vencido</span>';
                        }

                        // Si está por caducar en 20 días o menos
                        if (row.days_to_expire <= 20 && row.days_to_expire >= 0)
                        {
                            return '<span class="badge bg-warning">Por Caducar (' + row.days_to_expire + ' días)</span>';
                        }

                        // Si está vigente y faltan más de 20 días
                        return '<span class="badge bg-success">Vigente</span>';
                    }
                }
            ],
            rowCallback: function(row, data)
            {
                if (data.is_expired)
                {
                    $(row).addClass('table-danger');
                }
            },
            responsive: { details: { type: 'inline', target: 'tr' } },
            pageLength: 10
        });

        $('#filtrado-fechas').on('submit', function(e)
        {
            e.preventDefault(); // Evita el reload
            tablaLotes.ajax.reload(); // Recarga la tabla con los nuevos parámetros
        });


        // Alerta de mensaje que pregunta si vas a eliminar el registro o no
        $(document).on('submit', '.formulario-eliminar', function (e)
        {
            e.preventDefault();
            Swal.fire({
                title: '¿Estas seguro?',
                text: "Este proveedor se eliminara definitivamente!",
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/lotes/index.blade.php ENDPATH**/ ?>