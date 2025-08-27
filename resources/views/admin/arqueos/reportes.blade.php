@extends('adminlte::page')

@section('content_header')
    <h1><b>Arqueos/Reporte de arqueos</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Generar reporte</h3>
                </div>
                <div class="card-body">
                   <form action="{{ url('/admin/arqueos/generar_reporte') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="fecha_inicio">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="fecha_fin">Fecha Fin</label>
                            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="fecha_fin">Porcentaje a descuento aplicado</label>
                            <input type="number" name="porcentaje" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Generar PDF
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    
@stop
