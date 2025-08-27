<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Arqueos de Caja</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; font-size: 14px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-size: 13px; }
        td { font-size: 12px; }
        .total { text-align: right; font-weight: bold; padding-right: 10px; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #555; }
        .summary-box {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }
        .summary-box p { margin: 5px 0; }
        .summary-box strong { color: #333; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Arqueos de Caja</h1>
        
    </div>

    @if($arqueos->isEmpty())
        <p>No se encontraron arqueos en el período seleccionado.</p>
    @else
        <div class="summary-box">
            <h3>Resumen del Período</h3>
            <p><strong>Monto Inicial Total de Arqueos:</strong> ${{ number_format($totalMontoInicialReporte, 2) }}</p>
            <p><strong>Monto Final Total de Arqueos:</strong> ${{ number_format($totalMontoFinalReporte, 2) }}</p>
            <p><strong>Total de Ingresos (Estimado):</strong> ${{ number_format($totalIngresosReporte, 2) }}</p>
            <p><strong>Total de Egresos (Estimado):</strong> ${{ number_format($totalEgresosReporte, 2) }}</p>
            <p><strong>Saldo Neto del Período (Ingresos - Egresos):</strong> ${{ number_format($totalIngresosReporte - $totalEgresosReporte, 2) }}</p>
            <p><strong>Porcentaje de Descuento Aplicado:</strong> {{ $porcentajeDescuento }}%</p>
            <p><strong>Monto Descontado:</strong> ${{ number_format($montoDescontado, 2) }}</p>
            <p><strong>Monto Neto Después de Descuento:</strong> ${{ number_format($montoNeto, 2) }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nro</th>
                    <th>Fecha Apertura</th>
                    <th>Fecha Cierre</th>
                    <th>Monto Inicial</th>
                    <th>Monto Final</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                @php $contador = 1; @endphp
                @foreach($arqueos as $arqueo)
                <tr>
                    <td class="text-center">{{ $contador++ }}</td>
                    <td>{{ \Carbon\Carbon::parse($arqueo->fecha_apertura)->format('d/m/Y H:i') }}</td>
                    <td>{{ $arqueo->fecha_cierre ? \Carbon\Carbon::parse($arqueo->fecha_cierre)->format('d/m/Y H:i') : 'Pendiente' }}</td>
                    <td class="text-right">${{ number_format($arqueo->monto_inicial, 2) }}</td>
                    <td class="text-right">${{ number_format($arqueo->monto_final, 2) }}</td>
                    <td>{{ $arqueo->descripcion }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total">Total Monto Inicial:</td>
                    <td class="text-right">${{ number_format($totalMontoInicialReporte, 2) }}</td>
                    <td colspan="2"></td> {{-- Span for Monto Final and Descripción --}}
                </tr>
                <tr>
                    <td colspan="4" class="total">Total Monto Final:</td>
                    <td class="text-right">${{ number_format($totalMontoFinalReporte, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    @endif

    <div class="footer">
        <p>Reporte generado el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>