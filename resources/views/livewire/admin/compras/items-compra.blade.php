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
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}">{{ $producto->codigo . ' -- ' . $producto->nombre }}</option>
                            @endforeach
                        </select>
                        @error('productoId')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Lote <b style="color: red;">*</b></label>
                        <input type="text" name="" wire:model='codigoLote' class="form-control">
                        @error('codigoLote')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Cantidad <b style="color: red;">*</b></label>
                        <input type="number" name="" wire:model='cantidad' style="text-align: center;" class="form-control">
                        @error('cantidad')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Precio Compra <b style="color: red;">*</b></label>
                        <input type="text" name="" wire:model='precioCompra' style="text-align: center;" class="form-control">
                        @error('precioCompra')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Precio Venta <b style="color: red;">*</b></label>
                        <input type="text" name="" wire:model='precioVenta' style="text-align: center;" class="form-control">
                        @error('precioVenta')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Fecha de vencimiento</label>
                        <input type="date" name="" wire:model='fechaVencimiento' class="form-control">
                        @error('fechaVencimiento')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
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
            @if ($compra->detalles->count() > 0)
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
                        @foreach ($compra->detalles as $detalle)
                            <tr>
                                <td class="text-center">{{$loop->iteration}}</td>
                                <td>{{$detalle->producto->nombre}}</td>
                                <td class="text-center">{{$detalle->lote->codigo_lote}}</td>
                                <td class="text-center">{{$detalle->cantidad}}</td>
                                <td class="text-center">${{ number_format($detalle->precio_unitario, 2, ',', '.') }}</td>
                                <td class="text-center">${{ number_format($detalle->sub_total, 2, ',', '.') }}</td>
                                <td class="text-center">
                                    <button type="button" wire:click="borrar_items({{$detalle->id}})" class="btn btn-outline-danger btn-xs" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach

                        <tr>
                            <td colspan="5" style="text-align: right;"><strong>Total de la Compra:</strong></td>
                            <td class="text-center"><strong>${{ number_format($totalCompra, 2, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p>No hay productos en esta compra</p>
            @endif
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
