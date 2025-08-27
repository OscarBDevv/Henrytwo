@extends('adminlte::page')

@section('content_header')
    <h1><b>Ventas/Listado de ventas</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Ventas registradas</h3>
                    <div class="card-tools">
                        <a href="{{url('/admin/ventas/reporte')}}" target="_blank" class="btn btn-danger"><i class="fa fa-file-pdf"></i> Reporte</a>
                        @if($arqueoAbierto)
                            <a href="{{url('/admin/ventas/create')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Crear nuevo</a>
                        @else
                            <a href="{{url('/admin/arqueos/create')}}" class="btn btn-danger"><i class="fa fa-plus"></i> Abrir caja</a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <table id="mitabla" class="table table-striped table-bordered table-hover table-sm">
                        <thead class="thead-light">
                        <tr>
                            <th scope="col" style="text-align: center">Nro</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Precio total</th>
                            <th scope="col">Productos</th>
                            <th scope="col" style="text-align: center">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $contador = 1;?>
                        @foreach($ventas as $venta)
                            <tr>
                                <td style="text-align: center;vertical-align: middle">{{$contador++}}</td>
                                <td style="vertical-align: middle">{{$venta->fecha}}</td>
                                <td style="vertical-align: middle">Bs. {{$venta->precio_total}}</td>
                                <td style="vertical-align: middle">
                                    <ul>
                                        @foreach($venta->detallesVenta as $detalle)
                                            <li>
                                                {{$detalle->producto->nombre}} <br>
                                                {{ 'Cantidad: '.$detalle->cantidad.' ('.$detalle->producto->unidadMedida->numero." ".$detalle->producto->unidadMedida->nombre.")" }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td style="text-align: center;vertical-align: middle">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{url('/admin/ventas',$venta->id)}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                        <a href="{{url('/admin/ventas/'.$venta->id.'/edit')}}" class="btn btn-success btn-sm"><i class="fas fa-pencil"></i></a>
                                        <a href="{{url('/admin/ventas/pdf/'.$venta->id)}}" target="_blank" class="btn btn-warning btn-sm"><i class="fas fa-print"></i></a>
                                        {{-- Botón de impresión térmica modificado --}}
                                        <a href="#" class="btn btn-info btn-sm btn-impresion-termica" data-venta-id="{{ $venta->id }}">
                                            <i class="fas fa-print"></i> Impresión térmica
                                        </a>
                                        <form action="{{url('/admin/ventas',$venta->id)}}" method="post"
                                              onclick="preguntar{{$venta->id}}(event)" id="miFormulario{{$venta->id}}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0px 4px 4px 0px"><i class="fas fa-trash"></i></button>
                                        </form>
                                        <script>
                                            function preguntar{{$venta->id}}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea eliminar esta registro?',
                                                    text: '',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Eliminar',
                                                    confirmButtonColor: '#a5161d',
                                                    denyButtonColor: '#270a0a',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#miFormulario{{$venta->id}}');
                                                        form.submit();
                                                    }
                                                });
                                            }
                                        </script>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal para la impresión térmica --}}
    <div class="modal fade" id="printPdfModal" tabindex="-1" role="dialog" aria-labelledby="printPdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="printPdfModalLabel">Impresión de Factura Térmica</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- El iframe cargará el PDF --}}
                    <iframe id="pdfPrintFrame" style="width:100%; height:500px;" frameborder="0"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    {{-- Botón para imprimir manualmente si la impresión automática falla --}}
                    <button type="button" class="btn btn-primary" id="triggerPrintBtn"><i class="fas fa-print"></i> Imprimir</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('#mitabla').DataTable({
                "pageLength": 5,
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Ventas",
                    "infoEmpty": "Mostrando 0 a 0 de 0 Ventas",
                    "infoFiltered": "(Filtrado de _MAX_ total Ventas)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "infoThousands": ",", // Added for consistency
                    "lengthMenu": "Mostrar _MENU_ Ventas",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscador:",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
            });

            // Manejador de clic para el botón de "Impresión térmica"
            // Usamos delegación de eventos porque los botones están dentro de un bucle de tabla
            $(document).on('click', '.btn-impresion-termica', function(e) {
                e.preventDefault(); // Evita que el enlace abra una nueva pestaña directamente

                var ventaId = $(this).data('venta-id'); // Obtiene el ID de la venta del atributo data
                var pdfUrl = "{{ url('/admin/ventas/pdf_termica') }}/" + ventaId; // Construye la URL del PDF

                $('#pdfPrintFrame').attr('src', pdfUrl); // Establece la fuente del iframe
                $('#printPdfModal').modal('show'); // Muestra el modal

                // Una vez que el contenido del iframe se carga, intenta imprimir
                // Usamos .one() para asegurar que el evento se dispare solo una vez
                $('#pdfPrintFrame').one('load', function() {
                    try {
                        // Intenta enfocar el iframe y luego imprimir su contenido
                        this.contentWindow.focus();
                        this.contentWindow.print();
                    } catch (e) {
                        console.error("Error al intentar imprimir el iframe automáticamente:", e);
                        // Si la impresión automática falla (ej. por restricciones del navegador),
                        // notifica al usuario y permite la impresión manual.
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Impresión Automática',
                            text: 'El navegador bloqueó la impresión automática. Por favor, haga clic en el botón "Imprimir" dentro de la ventana emergente.',
                            confirmButtonText: 'Entendido'
                        });
                    }
                });
            });

            // Manejador de clic para el botón "Imprimir" dentro del modal (impresión manual)
            $('#triggerPrintBtn').on('click', function() {
                var iframe = document.getElementById('pdfPrintFrame');
                try {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch (e) {
                    console.error("Error al intentar imprimir manualmente el iframe:", e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Impresión',
                        text: 'No se pudo activar la impresión. Asegúrese de que el contenido del PDF se haya cargado correctamente.',
                        confirmButtonText: 'Ok'
                    });
                }
            });

            // Opcional: Limpiar la fuente del iframe cuando el modal se oculta
            // Esto ayuda a evitar problemas de caché o que se muestre el PDF anterior
            $('#printPdfModal').on('hidden.bs.modal', function () {
                $('#pdfPrintFrame').attr('src', '');
            });
        });
    </script>
@stop