@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.busine.title') }}
        <a href="{{ route('admin.busines.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.id') }}
                        </th>
                        <td>
                            {{ $busine->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.company_name') }}
                        </th>
                        <td>
                            {{ $busine->nombre }}
                        </td>
                    </tr>
                    <!-- <tr>
                        <th>
                            {{ trans('cruds.busine.fields.type_rif') }}
                        </th>
                        <td>
                            {{ DB::table('tipos_rif')->select('id','nombre')->get() ?? '' }}
                        </td>
                    </tr> -->
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.rif') }}
                        </th>
                        <td>
                            {{ $busine->rif }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Objeto de la Empresa
                        </th>
                        <td>
                            {{ $busine->objeto_empresa }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Dirección
                        </th>
                        <td>
                            {{ $busine->direccion ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Email Responsable Aplicación
                        </th>
                        <td>
                            {{ $busine->correo_electronico_responsable_aplicacion ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.first_name_rl') }}
                        </th>
                        <td>
                            {{ $busine->nombres_representante_legal }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.last_name_rl') }}
                        </th>
                        <td>
                            {{ $busine->apellidos_representante_legal }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.identity_card_rl') }}
                        </th>
                        <td>
                            {{ $busine->cedula_representante_legal ?? '' }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.position') }}
                        </th>
                        <td>
                            {{ $busine->cargo_representante_legal }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.tomo') }}
                        </th>
                        <td>
                            {{ $busine->registro_mercantil_tomo }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.folio') }}
                        </th>
                        <td>
                            {{ $busine->registro_mercantil_folio }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.number') }}
                        </th>
                        <td>
                            {{ $busine->registro_mercantil_numero }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.employer_number_ivss') }}
                        </th>
                        <td>
                            {{ $busine->numero_patronal_ivss ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.web') }}
                        </th>
                        <td>
                            {{ $busine->pagina_web ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.phone') }}
                        </th>
                        <td>
                            {{ $busine->telefono1 }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.company_types') }}
                        </th>
                        <td>
                            {{ $busine->company_types->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.economic_activity') }}
                        </th>
                        <td>
                            {{ $busine->economic_activity->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.economic_sectors') }}
                        </th>
                        <td>
                            {{ $busine->economic_sectors->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.state') }}
                        </th>
                        <td>
                            {{ $busine->state->nombre ?? '' }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.municipality') }}
                        </th>
                        <td>
                            {{ $busine->municipality->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.busine.fields.parishe') }}
                        </th>
                        <td>
                            {{ $busine->parishe->nombre ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection