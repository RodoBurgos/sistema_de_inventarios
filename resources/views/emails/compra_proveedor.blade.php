<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Orden de Compra Nº{{$compra->id}}</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
            color: #333;
        }

        h1 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 10px;
            text-align: center;
        }

        p {
            font-size: 16px;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #34495e;
            color: #ecf0f1;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #eaf2f8;
        }

        @media print {
            body {
                background-color: #fff;
                margin: 0;
            }

            table {
                box-shadow: none;
            }
        }
    </style>

</head>
<body>
    <h1>Orden de Compra Nº{{$compra->id}}</h1>
    <p>Estimado/a Proveedor: {{$proveedor->nombre.' '.$proveedor->apellido}}</p>
    <p>Adjuntamos los detalles de la orden de compra en fecha: {{$compra->fecha_compra}}</p>

    <table style="width: 100%;border-collapse:collapse;">
        <thead>
            <tr>
                <th>Nº</th>
                <th>Producto</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detalles as $detalle)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$detalle->producto->nombre}}</td>
                    <td>{{$detalle->cantidad}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Saludos cordiales, esperando su respuesta</p>
</body>
</html>