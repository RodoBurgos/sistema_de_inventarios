<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permisos
        $permissions = [
            //Roles
            'admin.roles.index',
            'admin.roles.create',
            'admin.roles.store',
            'admin.roles.edit',
            'admin.roles.update',
            'admin.roles.destroy',
            'admin.roles.asignar',
            'admin.roles.asignar_permisos',

            //Usuarios
            'admin.usuarios.index',
            'admin.usuarios.create',
            'admin.usuarios.store',
            'admin.usuarios.show',
            'admin.usuarios.edit',
            'admin.usuarios.update',
            'admin.usuarios.destroy',

            //Sucursales
            'admin.sucursales.index',
            'admin.sucursales.create',
            'admin.sucursales.store',
            'admin.sucursales.show',
            'admin.sucursales.edit',
            'admin.sucursales.update',
            'admin.sucursales.destroy',

            //Categorías
            'admin.categorias.index',
            'admin.categorias.create',
            'admin.categorias.store',
            'admin.categorias.edit',
            'admin.categorias.update',
            'admin.categorias.destroy',

            //Productos
            'admin.productos.index',
            'admin.productos.listado_productos',
            'admin.productos.create',
            'admin.productos.store',
            'admin.productos.show',
            'admin.productos.edit',
            'admin.productos.update',
            'admin.productos.destroy',

            //Productos
            'admin.proveedores.index',
            'admin.proveedores.listado_proveedores',
            'admin.proveedores.create',
            'admin.proveedores.store',
            'admin.proveedores.show',
            'admin.proveedores.edit',
            'admin.proveedores.update',
            'admin.proveedores.destroy',

            //Compras
            'admin.compras.index',
            'admin.compras.listado_compras',
            'admin.compras.create',
            'admin.compras.store',
            'admin.compras.show',
            'admin.compras.edit',
            'admin.compras.enviar_correo',
            'admin.compras.finalizar_compra',
            'admin.compras.destroy',

            //Lotes
            'admin.lotes.index',
            'admin.lotes.listado_lotes',

            //Inventario sucursales por lotes
            'admin.sucursales_por_lotes.index',
            'admin_sucursales_por_lotes.mostrar_inventario_por_sucursal',

            // Historial de movimientos
            'admin.movimientos.index'
        ];

        // Crear permisos
        foreach ($permissions as $permission)
        {
            Permission::create(['name' => $permission]);
        }
    }
}
