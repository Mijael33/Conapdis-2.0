@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.actOfCompliance.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.act-of-compliances.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.actOfCompliance.fields.id') }}
                        </th>
                        <td>
                            {{ $actOfCompliance->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.actOfCompliance.fields.num_acta') }}
                        </th>
                        <td>
                            {{ $actOfCompliance->num_acta }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.actOfCompliance.fields.date') }}
                        </th>
                        <td>
                            {{ $actOfCompliance->date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.actOfCompliance.fields.hour') }}
                        </th>
                        <td>
                            {{ $actOfCompliance->hour }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.actOfCompliance.fields.expedient') }}
                        </th>
                        <td>
                            {{ $actOfCompliance->expedient->num_expedient ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.actOfCompliance.fields.guide') }}
                        </th>
                        <td>
                            {{ $actOfCompliance->guide->num_guia ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.act-of-compliances.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection