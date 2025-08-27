@extends('adminlte::page')

@section('title', 'Reportes de Productos de Venta')

@section('content_header')
    <h1><b>Ventas/Reporte de Productos</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Generar Reporte</h3>
                </div>
                <div class="card-body">
                    {{-- El formulario ahora envía una solicitud GET a la misma ruta para filtrar --}}
                    <form action="{{ url('/admin/ventas/generar_reporte')  }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_inicio">Fecha Inicio</label>
                                    {{-- Asegúrate de que $fechaInicio se pase desde el controlador, por ejemplo: Carbon::now()->startOfYear()->format('Y-m-d') --}}
                                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ $fechaInicio ?? '' }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_fin">Fecha Fin</label>
                                    {{-- Asegúrate de que $fechaFin se pase desde el controlador, por ejemplo: Carbon::now()->endOfDay()->format('Y-m-d') --}}
                                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ $fechaFin ?? '' }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Reporte
                                </button>
                                {{-- Botón para limpiar los filtros y recargar la página --}}
                                <a href="" class="btn btn-secondary">
                                    <i class="fas fa-sync"></i> Limpiar Filtros
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Productos Más Vendidos --}}
        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Productos Más Vendidos</h3>
                </div>
                <div class="card-body">
                    @if($productosMasVendidos->isEmpty())
                        <p>No hay productos más vendidos en el período seleccionado.</p>
                    @else
                        <table class="table table-striped table-bordered table-hover table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nro</th>
                                    <th>Producto</th>
                                    <th>Unidad</th>
                                    <th>Total Vendido</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosMasVendidos as $index => $producto)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->unidad_medida ?? '' }}</td>
                                        <td>{{ $producto->total_vendido }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        {{-- Productos Menos Vendidos / Sin Ventas --}}
        <div class="col-md-6">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title">Productos Menos Vendidos / Sin Ventas</h3>
                </div>
                <div class="card-body">
                    @if($productosConBajasVentas->isEmpty())
                        <p>Todos los productos han tenido ventas en el período seleccionado.</p>
                    @else
                        <table class="table table-striped table-bordered table-hover table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nro</th>
                                    <th>Producto</th>
                                    <th>Unidad</th>
                                    <th>Total Vendido</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosConBajasVentas as $index => $producto)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->unidad_medida ?? '' }}</td>
                                        <td>{{ $producto->total_vendido }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Puedes añadir CSS personalizado aquí si lo necesitas --}}
@stop

@section('js')
    {{-- No se necesita DataTables para estas tablas si son pequeñas, pero puedes añadirlo si lo deseas --}}
@stop
