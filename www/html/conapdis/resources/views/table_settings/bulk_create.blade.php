@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Agregar tablas rápidamente</h3>
    <form method="POST" action="{{ route('table-settings.bulk-store') }}">
        @csrf
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Seleccionar</th>
                    <th>Tabla</th>
                    <th>¿Principal?</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tables as $table)
                <tr>
                    <td>
                        <input type="checkbox" name="tables[{{ $table }}][selected]" value="1">
                    </td>
                    <td>{{ $table }}</td>
                    <td>
                        <input type="checkbox" name="tables[{{ $table }}][es_principal]" value="1">
                    </td>
                    <td>
                        <input type="text" name="tables[{{ $table }}][descripcion]" class="form-control" placeholder="Descripción opcional">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <button class="btn btn-primary">Guardar seleccionados</button>
        <a href="{{ route('table-settings.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
