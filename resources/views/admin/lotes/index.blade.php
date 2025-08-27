@extends('adminlte::page')

@section('title', 'Listado de Lotes')

@section('content_header')
    <h1><b>Listado de Lotes</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8"> {{-- Ajustado a 12 para ocupar todo el ancho si no hay sidebar --}}
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Lotes registrados</h3>
                    <div class="card-tools">
                        {{-- Si tienes un reporte de lotes, puedes habilitar esta línea --}}
                        {{-- <a href="{{url('/admin/lotes/reporte')}}" target="_blank" class="btn btn-danger"><i class="fa fa-file-pdf"></i> Reporte</a> --}}
                        <a href="{{url('/admin/lotes/create')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Crear nuevo</a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="mitabla" class="table table-striped table-bordered table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col" style="text-align: center">Nro</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Código de Lote</th>
                                <th scope="col">Fecha de Vencimiento</th>
                                <th scope="col">Unidades por Caja</th>
                                <th scope="col">Cantidad de Cajas</th>
                                <th scope="col">Cantidad de Unidades</th>
                               
                            
                            </tr>
                        </thead>
                        <tbody>
                            <?php $contador = 1;?>
                            @foreach($lotes as $lote)
                                <tr>
                                    <td style="text-align: center">{{$contador++}}</td>
                                    <td>{{$lote->producto->nombre ?? 'N/A'}}</td> {{-- Asumiendo una relación con Producto --}}
                                    <td>{{$lote->codigo_lote}}</td>
                                    <td>{{ \Carbon\Carbon::parse($lote->fecha_vencimiento)->format('d/m/Y') }}</td> {{-- Formatear fecha --}}
                                    <td>{{$lote->unidades_por_caja}}</td>
                                    <td>{{$lote->cantidad_cajas}}</td>
                                    <td>{{$lote->cantidad_unidades}}</td>
                                   
                                    
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
       <div class="cold-md-6">
         {{-- Sección de Alertas de Vencimiento --}}
            @if($expiringLotes->isNotEmpty())
                <div class="callout callout-warning">
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Alertas de Vencimiento Próximo</h5>
                    <p>Los siguientes lotes vencerán en el próximo mes:</p>
                    <ul>
                        @foreach($expiringLotes as $expiringLote)
                            <li>
                                <strong>Lote {{ $expiringLote->producto->nombre ?? 'N/A' }} - {{ $expiringLote->codigo_lote }}</strong>
                                (Caja x{{ $expiringLote->unidades_por_caja }}) vence el
                                <strong>{{ \Carbon\Carbon::parse($expiringLote->fecha_vencimiento)->format('d/m/Y') }}</strong>.
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- Fin Sección de Alertas de Vencimiento --}}
       </div>
    </div>
@stop

@section('css')
    {{-- Agrega aquí cualquier CSS específico si lo necesitas --}}
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('#mitabla').DataTable({
                "pageLength": 10, // Puedes ajustar el número de elementos por página
                "language": {
                    "emptyTable": "No hay lotes registrados",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ lotes",
                    "infoEmpty": "Mostrando 0 a 0 de 0 lotes",
                    "infoFiltered": "(Filtrado de _MAX_ total lotes)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Mostrar _MENU_ lotes",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "No se encontraron lotes que coincidan con la búsqueda",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                "order": [[ 0, "asc" ]] // Ordena por la primera columna (Nro) ascendente por defecto
            });
        });
    </script>
@stop