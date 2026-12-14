@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.guidelaborInsertion.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guidelabor-insertions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.id') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.ejecutivos') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->ejecutivos }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.empleados') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->empleados }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.obreros') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->obreros }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.total_nomina') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->total_nomina }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.guide_inspection') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->guide_inspection->date_inspection ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.de_20_a_39') }}
                        </th>
                        <td>
                            {{ App\Models\GuidelaborInsertion::DE_20_A_39_RADIO[$guidelaborInsertion->de_20_a_39] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.de_40_a_59') }}
                        </th>
                        <td>
                            {{ App\Models\GuidelaborInsertion::DE_40_A_59_RADIO[$guidelaborInsertion->de_40_a_59] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.de_60_a_79') }}
                        </th>
                        <td>
                            {{ App\Models\GuidelaborInsertion::DE_60_A_79_RADIO[$guidelaborInsertion->de_60_a_79] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.de_80_a_99') }}
                        </th>
                        <td>
                            {{ App\Models\GuidelaborInsertion::DE_80_A_99_RADIO[$guidelaborInsertion->de_80_a_99] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.de_100_a_119') }}
                        </th>
                        <td>
                            {{ App\Models\GuidelaborInsertion::DE_100_A_119_RADIO[$guidelaborInsertion->de_100_a_119] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidelaborInsertion.fields.supera_num_119') }}
                        </th>
                        <td>
                            {{ $guidelaborInsertion->supera_num_119 }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guidelabor-insertions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection