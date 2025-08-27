@extends('adminlte::page')

@section('content_header')
    <h1><b>Unidades de Medida / Registro de una nueva unidad</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Ingrese los datos de la unidad de medida</h3>
                </div>
                <div class="card-body">
                    {{-- La acción del formulario debe apuntar a la ruta de almacenamiento de unidades de medida --}}
                    {{-- Si es para edición, necesitarías una lógica similar a la de proveedores para usar PUT y precargar datos --}}
                    <form action="{{ url('/admin/unidades_medidas/create') }}" method="post">
                        @csrf
                        <div class="row">
                            {{-- Campo para el Nombre de la Unidad de Medida --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre de la Unidad <b style="color: red">(*)</b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-ruler-combined"></i></span> {{-- Icono de regla --}}
                                        </div>
                                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" name="nombre" id="nombre" placeholder="Ej: Kilogramo, Litro, Unidad" required>
                                    </div>
                                    @error('nombre')
                                        <small style="color: red;">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            {{-- Campo para la Abreviatura --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="abreviatura">Abreviatura <b style="color: red">(*)</b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-text-width"></i></span> {{-- Icono de texto --}}
                                        </div>
                                        <input type="text" class="form-control @error('abreviatura') is-invalid @enderror" value="{{ old('abreviatura') }}" name="abreviatura" id="abreviatura" placeholder="Ej: kg, L, ud" required>
                                    </div>
                                    @error('abreviatura')
                                        <small style="color: red;">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            {{-- Campo para el Número (Factor de Conversión) --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="numero">Número</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calculator"></i></span> {{-- Icono de calculadora --}}
                                        </div>
                                        <input type="number"  class="form-control @error('numero') is-invalid @enderror" value="{{ old('numero') }}" 
                                        name="numero" id="numero" >
                                    </div>
                                    @error('numero')
                                        <small style="color: red;">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            {{-- Campo para la Descripción --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="descripcion">Descripción</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-info-circle"></i></span> {{-- Icono de información --}}
                                        </div>
                                        <input type="text" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion') }}" 
                                        name="descripcion" id="descripcion" placeholder="Descripción de la unidad">
                                    </div>
                                    @error('descripcion')
                                        <small style="color: red;">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Registrar Unidad</button>
                                    {{-- Botón para cancelar y volver a la lista de unidades (si existe) --}}
                                    <a href="{{ url('/admin/unidades_medidas') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Aquí puedes agregar CSS específico para esta vista si es necesario --}}
@stop

@section('js')
    {{-- Aquí puedes agregar JS específico para esta vista si es necesario --}}
@stop