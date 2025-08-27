@extends('adminlte::page')

@section('content_header')
    <h1><b>Bienvenido {{ $empresa->nombre_empresa }}</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/roles') }}" class="info-box-icon bg-info">
                    <span class=""><i class="fas fa-user-check"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Roles registrado</span>
                    <span class="info-box-number">{{ $total_roles }} roles</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/usuarios') }}" class="info-box-icon bg-primary">
                    <span class=""><i class="fas fa-users"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Usuarios registrado</span>
                    <span class="info-box-number">{{ $total_usuarios }} usuarios</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/categorias') }}" class="info-box-icon bg-success">
                    <span class=""><i class="fas fa-tags"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Categorías registrado</span>
                    <span class="info-box-number">{{ $total_categorias }} categorías</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/productos') }}" class="info-box-icon bg-warning">
                    <span class=""><i class="fas fa-list"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Productos registrados</span>
                    <span class="info-box-number">{{ $total_productos }} productos</span>
                </div>

                {{-- La alerta de stock bajo con posicionamiento absoluto --}}
                @if ($productos_stock_bajo > 0)
                    <span class="alerta-stock-bajo" style="font-size: 9pt">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ $productos_stock_bajo }} producto en stock bajo
                    </span>
                @endif

            </div>
        </div>

        <style>
            /* Estilos para el contenedor del info-box */
            .info-box.zoomP {
                position: relative;
                /* Esencial para que el span se posicione en relación a este div */
                overflow: hidden;
                /* Oculta cualquier contenido que se desborde del contenedor */
            }

            /* Estilos para la etiqueta de alerta */
            .alerta-stock-bajo {
                position: absolute;
                top: 0;
                /* Coloca la etiqueta en la parte superior */
                right: 0;
                /* Coloca la etiqueta en la parte derecha */
                padding: 4px 8px;
                /* Espaciado interno */
                background-color: #dc3545;
                /* Color de fondo rojo (de Bootstrap) */
                color: white;
                /* Color del texto */
                font-weight: bold;
                font-size: 1em;
                border-bottom-left-radius: 5px;
                /* Bordes redondeados para un mejor diseño */
                z-index: 10;
                /* Asegura que la alerta esté por encima de otros elementos */
            }

            /* Opcional: ajustar el tamaño del ícono en la alerta */
            .alerta-stock-bajo i {
                font-size: 0.9em;
            }
        </style>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/proveedores') }}" class="info-box-icon bg-danger">
                    <span class=""><i class="fas fa-list"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Proveedores registrado</span>
                    <span class="info-box-number">{{ $total_proveedores }} proveedores</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/compras') }}" class="info-box-icon bg-dark">
                    <span class=""><i class="fas fa-shopping-cart"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Compras registrado</span>
                    <span class="info-box-number">{{ $total_compras }} compras</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/clientes') }}" class="info-box-icon bg-info">
                    <span class=""><i class="fas fa-users"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Clientes registrado</span>
                    <span class="info-box-number">{{ $total_clientes }} clientes</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <a href="{{ url('/admin/arqueos') }}" class="info-box-icon bg-primary">
                    <span class=""><i class="fas fa-cash-register"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Arqueos registrado</span>
                    <span class="info-box-number">{{ $total_arqueos }} arqueos</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box zoomP">
                <!-- Puedes usar un ícono que represente inventario o dinero -->
                <a href="#" class="info-box-icon bg-info">
                    <span class=""><i class="fas fa-box-open"></i></span>
                </a>
                <div class="info-box-content">
                    <span class="info-box-text">Valor Total de Inventario</span>
                    <!-- Muestra el valor de inventario formateado a 2 decimales -->
                    <span class="info-box-number">Bs. {{ number_format($total_valor_inventario, 2) }}</span>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Total cantidad de ventas</h3>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Total costo de ventas</h3>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="myChart2"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')
    <?php
    $meses = array_fill(1, 12, 0);
    $suma_ventas = array_fill(1, 12, 0);
    foreach ($ventas as $venta) {
        $fecha = strtotime($venta['fecha']);
        $mes = date('m', $fecha);
    
        $meses[(int) $mes]++;
        $suma_ventas[(int) $mes] += $venta['precio_total'];
    }
    
    $reporte_cantidad = implode(',', $meses);
    $reporte_ventas = implode(',', $suma_ventas);
    ?>
    <script>
        var meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
            'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        var datos = [{{ $reporte_cantidad }}];
        const ctx2 = document.getElementById('myChart');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Cantidad de ventas',
                    data: datos,
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <script>
        var meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
            'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        var datos = [{{ $reporte_ventas }}];
        const ctx = document.getElementById('myChart2');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Monto Total de ventas',
                    data: datos,
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@stop
