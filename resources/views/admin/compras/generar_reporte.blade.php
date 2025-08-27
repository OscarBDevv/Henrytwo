<!-- resources/views/reportes/compras/pdf.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Compras</title>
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
        
        <h3>Reporte de Compras</h3>
        <p>Del {{ $fecha_inicio }} al {{ $fecha_fin }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>N° Compra</th>
                <th>Proveedor</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($compras as $compra)
            <tr>
                <td>{{ $compra->fecha}}</td>
                <td style="text-align: center">{{ $compra->id }}</td>
                <td>{{ $compra->proveedor->nombre }}</td>
                <td>${{ number_format($compra->precio_total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Total General:</td>
                <td>${{ number_format($totalCompras, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    @if($compras->count() > 0)
        @foreach($compras as $compra)
        <h3>Detalle de Compra #{{ $compra->id }}</h3>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                $totalCompra = 0;
                $compra->detalles->each(function($detalle) use (&$totalCompra) {
                    $totalCompra += $detalle->producto->precio_compra * $detalle->cantidad;
                });    
                @endphp
                
                @foreach($compra->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td style="text-align: center">{{ $detalle->cantidad }}</td>
                    <td>${{ number_format($detalle->producto->precio_compra, 2) }}</td>
                    <td>${{ number_format($detalle->producto->precio_compra * $detalle->cantidad, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total">Total Compra:</td>
                    <td>${{ number_format($totalCompra, 2) }}</td>
                </tr>
            </tfoot>
        </table>
        @endforeach
    @else
        <p>No se encontraron compras en el rango de fechas seleccionado.</p>
    @endif

    <div class="footer">
        <p>Generado el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>