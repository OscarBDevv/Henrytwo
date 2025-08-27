<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Arqueo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header, .footer {
            text-align: center;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        h1 {
            font-size: 24px;
            margin: 0;
            padding: 0;
        }
        h2 {
            font-size: 18px;
            margin: 10px 0;
            padding: 0;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 20px 0;
            background-color: #f9f9f9;
        }
        .summary-box p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            margin-top: 20px;
            font-size: 14px;
        }
        .totals p {
            margin: 5px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        
        <h1>Reporte de Arqueo de Caja</h1>
        <p><strong>Empresa:</strong> {{ $empresa->nombre }}</p>
        <p><strong>NIT:</strong> {{ $empresa->nit }}</p>
        <p><strong>Dirección:</strong> {{ $empresa->direccion }}</p>
    </div>

    <hr>

    <h2>Datos del Arqueo</h2>
    <div class="summary-box">
        <p><strong>Nro de Arqueo:</strong> {{ $arqueo->id }}</p>
        <p><strong>Fecha de Apertura:</strong> {{ \Carbon\Carbon::parse($arqueo->fecha_apertura)->format('d/m/Y H:i') }}</p>
        <p><strong>Monto Inicial:</strong> Bs. {{ number_format($arqueo->monto_inicial, 2) }}</p>
        @if ($arqueo->fecha_cierre)
            <p><strong>Fecha de Cierre:</strong> {{ \Carbon\Carbon::parse($arqueo->fecha_cierre)->format('d/m/Y H:i') }}</p>
            <p><strong>Monto Final:</strong> Bs. {{ number_format($arqueo->monto_final, 2) }}</p>
        @endif
        <p><strong>Descripción:</strong> {{ $arqueo->descripcion }}</p>
    </div>

    <h2>Productos Vendidos</h2>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="text-right">Cantidad</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productosVendidos as $nombre => $datos)
                <tr>
                    <td>{{ $nombre }}</td>
                    <td class="text-right">{{ $datos['cantidad']." ".$datos['unidad_medida'] }}</td>
                    <td class="text-right">Bs. {{ number_format($datos['subtotal'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h2>Productos Comprados</h2>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="text-right">Cantidad</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productosComprados as $nombre => $datos)
                <tr>
                    <td>{{ $nombre }}</td>
                    <td class="text-right">{{ $datos['cantidad']." ".$datos['unidad_medida'] }}</td>
                    <td class="text-right">Bs. {{ number_format($datos['subtotal'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h2>Resumen de Movimientos</h2>
    <div class="totals">
        <p><strong>Total de Ingresos:</strong> Bs. {{ number_format($total_ingresos, 2) }}</p>
        <p><strong>Total de Egresos:</strong> Bs. {{ number_format($total_egresos, 2) }}</p>
    </div>

    <hr>

    <div class="footer">
        <p>Reporte generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>