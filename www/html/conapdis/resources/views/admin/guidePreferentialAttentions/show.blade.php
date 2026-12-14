@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.guidePreferentialAttention.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-preferential-attentions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.guidePreferentialAttention.fields.id') }}
                        </th>
                        <td>
                            {{ $guidePreferentialAttention->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidePreferentialAttention.fields.pleno_acceso') }}
                        </th>
                        <td>
                            <input type="checkbox" disabled="disabled" {{ $guidePreferentialAttention->pleno_acceso ? 'checked' : '' }}>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidePreferentialAttention.fields.buen_trato') }}
                        </th>
                        <td>
                            <input type="checkbox" disabled="disabled" {{ $guidePreferentialAttention->buen_trato ? 'checked' : '' }}>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidePreferentialAttention.fields.debida_informacion') }}
                        </th>
                        <td>
                            <input type="checkbox" disabled="disabled" {{ $guidePreferentialAttention->debida_informacion ? 'checked' : '' }}>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidePreferentialAttention.fields.agilidad_en_los_tramites') }}
                        </th>
                        <td>
                            <input type="checkbox" disabled="disabled" {{ $guidePreferentialAttention->agilidad_en_los_tramites ? 'checked' : '' }}>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guidePreferentialAttention.fields.guide_inspection') }}
                        </th>
                        <td>
                            {{ $guidePreferentialAttention->guide_inspection->num_guia ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-preferential-attentions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection