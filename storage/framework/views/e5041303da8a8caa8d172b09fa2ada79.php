  

<?php $__env->startSection('css'); ?> 
    
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content_header'); ?>
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Listado de Productos</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(url('/home')); ?>">Inicio</a></li>
              <li class="breadcrumb-item active">Listado de Productos</li>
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
                    <h3 class="card-title">Productos registradas</h3>

                    <div class="card-tools">
                        <a href="<?php echo e(url('/admin/productos/create')); ?>" class="btn bg-purple text-white"><i class="fas fa-plus"></i> Nuevo Producto</a>
                    </div>
                </div>
                
                <div class="card-body" style="display: block;">
                    <table id="tabla-productos" class="table table-sm table-hover table-bordered align-middle w-100">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 6%;">Código</th>
                                <th style="width: 18%;">Nombre</th>
                                <th style="width: 12%;">Categoría</th>
                                <th style="width: 8%;">Compra</th>
                                <th style="width: 8%;">Venta</th>
                                <th style="width: 6%;">Stock Mín.</th>
                                <th style="width: 6%;">Imagen</th>
                                <th style="width: 6%;">Estado</th>
                                <th style="width: 10%;">Acción</th>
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
            const url_productos = "<?php echo e(url('/admin/productos')); ?>";

            $('#tabla-productos').DataTable(
            {
                // Traducción completa al español
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ de _END_ de _TOTAL_ Productos",
                    "infoEmpty": "Mostrando 0 de 0 de 0 Productos",
                    "infoFiltered": "(Filtrado de _MAX_ total Productos)",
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
                ajax: '<?php echo e(route("admin.productos.listado_productos")); ?>',

                // Definición de columnas y cómo se renderiza cada una
                columns: [
                    {
                        data: 'codigo',
                        className: 'text-center',
                        width: '6%' 
                    },
                    {
                        data: 'nombre', // Incluye nombre + descripción
                        width: '5%' 
                    },
                    {
                        data: 'categoria_nombre', // Categoría del producto
                        width: '12%' 
                    },
                    {
                        data: 'precio_compra',
                        className: 'text-end',
                        width: '8%',
                        render: data => `$${parseFloat(data).toFixed(2)}`
                    },
                    {
                        data: 'precio_venta',
                        className: 'text-end',
                        width: '8%',
                        render: data => `$${parseFloat(data).toFixed(2)}`
                    },
                    {
                        data: 'stock_minimo',
                        className: 'text-center',
                        width: '6%'
                    },
                    {
                        data: 'imagen',
                        width: '6%',
                        render: data => `<img src="${data}" width="50" height="50" class="rounded" loading="lazy">`
                    },
                    {
                        data: 'estado',
                        className: 'text-center',
                        width: '6%',
                        render: data => data
                            ? '<span class="badge bg-success">Activo</span>'
                            : '<span class="badge bg-danger">Inactivo</span>'
                    },
                    {
                        data: 'id_encriptado',
                        className: 'text-center',
                        width: '10%',
                        render: function(data, type, row)
                        {
                            return `
                            <div class="btn-group" role="group" aria-label="Acciones">
                                <a href="${url_productos}/${data}" class="btn btn-sm btn-secondary d-flex align-items-center justify-content-center">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="${url_productos}/${data}/edit" class="btn btn-sm btn-success d-flex align-items-center justify-content-center">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="${url_productos}/${data}" method="POST" class="formulario-eliminar d-inline-block">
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
                    text: "Este producto se eliminara definitivamente!",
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema_inventario\resources\views/admin/productos/index.blade.php ENDPATH**/ ?>