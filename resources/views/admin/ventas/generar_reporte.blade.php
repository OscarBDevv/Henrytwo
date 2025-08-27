<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Reporte de Ventas</h3>
        <p>Del {{ $fecha_inicio }} al {{ $fecha_fin }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th colspan="2" style="text-align: center;">Resumen de Totales</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total de Ventas:</td>
                <td class="total">${{ number_format($totalVentas, 2) }}</td>
            </tr>
            <tr>
                <td>Total de Costos:</td>
                <td class="total">${{ number_format($totalCostoProductos, 2) }}</td>
            </tr>
            <tr>
                <td>**Ganancia Neta:**</td>
                <td class="total">${{ number_format($gananciaNeta, 2) }}</td>
            </tr>
        </tbody>
    </table>
    
    <hr>
    
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>N° Venta</th>
                <th>Cliente</th>
                <th>Total Venta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td>{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}</td>
                <td style="text-align: center">{{ $venta->id }}</td>
                <td>{{ $venta->cliente->nombre_cliente }}</td>
                <td>${{ number_format($venta->precio_total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Total General:</td>
                <td>${{ number_format($totalVentas, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    @if($ventas->count() > 0)
        @foreach($ventas as $venta)
        <h3>Detalle de Venta #{{ $venta->id }}</h3>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio de Venta</th>
                    <th>Subtotal de Venta</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detallesVenta as $detalle)
                <tr>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td style="text-align: center">{{ $detalle->cantidad ." ".$detalle->producto->unidadMedida->nombre}}</td>
                    <td>${{ number_format($detalle->producto->precio_venta, 2) }}</td>
                    <td>${{ number_format($detalle->producto->precio_venta * $detalle->cantidad, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total">Costo Total Venta:</td>
                    <td>${{ number_format($venta->detallesVenta->sum(function($d) { return $d->producto->precio_venta * $d->cantidad; }), 2) }}</td>
                </tr>
            </tfoot>
        </table>
        @endforeach
    @else
        <p>No se encontraron ventas en el rango de fechas seleccionado.</p>
    @endif

    <div class="footer">
        <p>Generado el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>