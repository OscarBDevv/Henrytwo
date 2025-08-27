<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Compra</title>
    <style>
        body { font-family: sans-serif; }
        .header, .details, .items { margin-bottom: 20px; }
        .header h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total-row { font-weight: bold; background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Detalle de Compra</h1>
        
    </div>

    <div class="details">
        <h3>Información de la Compra</h3>
        <p><strong>Fecha de Compra:</strong> {{ $compra->fecha }}</p>
        <p><strong>Comprobante:</strong> {{ $compra->comprobante }}</p>
        <p><strong>Proveedor:</strong> {{ $compra->proveedor->nombre }}</p>
    </div>

    <div class="items">
        <h3>Productos Comprados</h3>
        <table>
            <thead>
                <tr>
                    <th>Nro</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    
                    <th>SubTotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalCompra = 0;
                @endphp
                @foreach($compra->detalles as $detalle)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td>{{ $detalle->cantidad." ".$detalle->producto->unidadMedida->nombre  }}</td>
                    
                    <td>Bs. {{ number_format($detalle->cantidad * $detalle->producto->precio_compra, 2) }}</td>
                </tr>
                @php
                    $totalCompra += $detalle->cantidad * $detalle->producto->precio_compra;
                @endphp
                @endforeach
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">Precio Total:</td>
                    <td>Bs. {{ number_format($totalCompra, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>