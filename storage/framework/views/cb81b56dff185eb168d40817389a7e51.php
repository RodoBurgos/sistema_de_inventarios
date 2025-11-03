  

<?php $__env->startSection('css'); ?> 
    
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Listado de Proveedores</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Proveedores</li>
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
                    <h3 class="card-title">Proveedores registrados</h3>

                    <div class="card-tools">
                        <a href="<?php echo e(url('/admin/proveedores/create')); ?>" class="btn bg-purple text-white"><i class="fas fa-plus"></i> Nuevo Proveedor</a>
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <table id="tabla-proveedores" class="table table-sm table-hover table-bordered align-middle w-100">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Nº</th>
                                <th>Empresa</th>
                                <th>Proveedor</th>
                                <th>Dirección</th>
                                <th>Celular</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Acción</th>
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
        // Constantes para las rutas show, edit, eliminar
        const url_proveedores = "<?php echo e(url('/admin/proveedores')); ?>";

        $('#tabla-proveedores').DataTable(
        {
            // Traducción completa al español
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ de _END_ de _TOTAL_ Proveedores",
                "infoEmpty": "Mostrando 0 de 0 de 0 Proveedores",
                "infoFiltered": "(Filtrado de _MAX_ total Proveedores)",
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
            // Activa procesamiento y paginación en el servidor
            serverSide: true,
            processing: true,

            // Ruta que devuelve los datos en formato JSON
            ajax: '<?php echo e(route("admin.proveedores.listado_proveedores")); ?>',

            // Definición de columnas y cómo se renderiza cada una
            columns: [
                {
                    data: null,
                    className: 'text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'empresa',
                    className: 'text-center',
                },
                {
                    data: 'nombre',
                },
                {
                    data: 'direccion',
                    className: 'text-end',
                },
                {
                    data: 'celular',
                    className: 'text-end',
                },
                {
                    data: 'telefono',
                    className: 'text-center',
                },
                {
                    data: 'email',
                    className: 'text-center',
                },
                {
                    data: 'id_encriptado',
                    className: 'text-center',
                    render: function(data, type, row)
                    {
                        return `
                        <div class="btn-group" role="group" aria-label="Acciones">
                            <a href="${url_proveedores}/${data}" class="btn btn-sm btn-secondary d-flex align-items-center justify-content-center">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="${url_proveedores}/${data}/edit" class="btn btn-sm btn-success d-flex align-items-center justify-content-center">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="${url_proveedores}/${data}" method="POST" class="formulario-eliminar d-inline-block">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        `;
                    }
                }
            ],

            // Modo responsivo: solo muestra el botón ➕ si no hay espacio
            responsive: {
                details: {
                    type: 'inline', // Expande en la misma fila
                    target: 'tr'    // Aplica a toda la fila
                }
            },
            // Cantidad de registros por página
            pageLength: 10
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/proveedores/index.blade.php ENDPATH**/ ?>