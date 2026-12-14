@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.guideWorkerRegistration.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-worker-registrations.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.id') }}
                        </th>
                        <td>
                            {{ $guideWorkerRegistration->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.ha_informado_conapdis') }}
                        </th>
                        <td>
                            {{ App\Models\GuideWorkerRegistration::HA_INFORMADO_CONAPDIS_RADIO[$guideWorkerRegistration->ha_informado_conapdis] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.ultimo_periodo_inf') }}
                        </th>
                        <td>
                            {{ $guideWorkerRegistration->ultimo_periodo_inf }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.constancia_primer_sem') }}
                        </th>
                        <td>
                            {{ App\Models\GuideWorkerRegistration::CONSTANCIA_PRIMER_SEM_RADIO[$guideWorkerRegistration->constancia_primer_sem] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.date_primer_sem') }}
                        </th>
                        <td>
                            {{ $guideWorkerRegistration->date_primer_sem }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.constancia_segundo_sem') }}
                        </th>
                        <td>
                            {{ $guideWorkerRegistration->constancia_segundo_sem }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.date_segundo_sem') }}
                        </th>
                        <td>
                            {{ $guideWorkerRegistration->date_segundo_sem }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideWorkerRegistration.fields.guide_inspection') }}
                        </th>
                        <td>
                            {{ $guideWorkerRegistration->guide_inspection->num_guia ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-worker-registrations.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection