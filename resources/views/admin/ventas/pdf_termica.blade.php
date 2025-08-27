<html>
<head>
    <meta charset="UTF-8">
    <title>Factura #{{$venta->id}}</title>
    <style>
        /* Reset y configuración base */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            width: 80mm;
            min-height: 100mm;
            font-family: 'Arial Narrow', sans-serif;
            font-size: 9pt;
            padding: 2mm;
            margin: 0 auto;
        }

        /* Encabezado */
        .header {
            text-align: center;
            margin-bottom: 2mm;
            padding-bottom: 2mm;
            border-bottom: 1px dashed #000;
        }
        .logo {
            max-width: 50mm;
            max-height: 15mm;
            margin: 0 auto 1mm;
            display: block;
        }
        .company-name {
            font-weight: bold;
            font-size: 10pt;
            margin-bottom: 1mm;
        }

        /* Datos de factura */
        .invoice-info {
            text-align: center;
            margin: 2mm 0;
        }
        .invoice-number {
            font-weight: bold;
            font-size: 11pt;
        }

        /* Tabla de productos */
        .product-table {
            width: 95%;
            border-collapse: collapse;
            margin: 2mm 0;
            font-size: 8pt;
        }
        .product-table th {
            padding: 1mm;
            border-bottom: 1px solid #000;
            text-align: left;
        }
        .product-table td {
            padding: 1mm;
            border-bottom: 1px dashed #ccc;
            vertical-align: top;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Totales */
        .totals {
            margin: 3mm 0;
            font-size: 9pt;
        }
        .total-row {
            font-weight: bold;
            border-top: 1px solid #000;
            border-bottom: 2px double #000;
        }

        /* Pie de página */
        .footer {
            margin-top: 3mm;
            padding-top: 2mm;
            border-top: 1px dashed #000;
            text-align: center;
            font-size: 8pt;
        }
    </style>
</head>

<body>
<!-- Encabezado -->
<div class="header">

    <div class="company-name">{{ $empresa->nombre_empresa }}</div>
    <div>{{ $empresa->tipo_empresa }}</div>
    <div>NIT: {{ $empresa->nit }}</div>
    <div>Tel: {{ $empresa->telefono }}</div>
</div>

<!-- Información de factura -->
<div class="invoice-info">
    <div class="invoice-number">FACTURA #{{ $venta->id }}</div>
    <div>ORIGINAL</div>
</div>

<!-- Datos del cliente -->
<table style="width: 100%; margin-bottom: 2mm;">
    <tr>
        <td width="50%"><strong>Fecha:</strong> {{ date('d/m/Y', strtotime($venta->fecha)) }}</td>
        <td width="50%"><strong>NIT/CI:</strong> {{ $venta->cliente->nit_codigo }}</td>
    </tr>
    <tr>
        <td colspan="2"><strong>Señor(es):</strong> {{ $venta->cliente->nombre_cliente }}</td>
    </tr>
</table>

<!-- Detalle de productos -->
<table class="product-table" style="">
    <thead>
    <tr>
        <th >Cant</th>
        <th >Descripción</th>
        <th class="text-right">P.Unit</th>
        <th class="text-right">Subtotal</th>
    </tr>
    </thead>
    <tbody>
    @php
        $total = 0;
        $totalItems = 0;
    @endphp

    @foreach($venta->detallesVenta as $detalle)
        @php
            $subtotal = $detalle->cantidad * $detalle->producto->precio_venta;
            $total += $subtotal;
            $totalItems += $detalle->cantidad;
        @endphp
        <tr>
            <td class="text-center">{{ $detalle->cantidad }}</td>
            <td>
                {{ Str::limit($detalle->producto->nombre, 25) }}
                <br>
                <small>{{ $detalle->producto->descripcion ." 
                (".$detalle->producto->unidadMedida->numero." ".$detalle->producto->unidadMedida->nombre.")" 
                 }}</small>
            </td>
            <td class="text-right">{{ $moneda->symbol }} {{ number_format($detalle->producto->precio_venta, 2) }}</td>
            <td class="text-right">{{ $moneda->symbol }} {{ number_format($subtotal, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr class="total-row">
        <td class="text-center"></td>
        <td>TOTAL</td>
        <td class="text-right"></td>
        <td class="text-right">{{ $moneda->symbol }} {{ number_format($total, 2) }}</td>
    </tr>
    </tfoot>
</table>

<!-- Totales y literal -->
<div class="totals">
    <div><strong>Monto a cancelar:</strong> {{ $moneda->symbol }} {{ number_format($venta->precio_total, 2) }}</div>
    <div><strong>Son:</strong> {{ $literal }}</div>
</div>

<!-- Pie de página -->
<div class="footer">
    GRACIAS POR SU PREFERENCIA<br>
    {{ $empresa->nombre_empresa }}<br>
    {{ $empresa->correo }}
</div>
</body>
</html>
