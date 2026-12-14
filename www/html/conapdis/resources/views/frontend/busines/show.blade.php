@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.show') }} {{ trans('cruds.busine.title') }}
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.busines.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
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
                                        {{ $busine->company_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.type_rif') }}
                                    </th>
                                    <td>
                                        {{ App\Models\Busine::TYPE_RIF_SELECT[$busine->type_rif] ?? '' }}
                                    </td>
                                </tr>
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
                                        {{ trans('cruds.busine.fields.is_major') }}
                                    </th>
                                    <td>
                                        <input type="checkbox" disabled="disabled" {{ $busine->is_major ? 'checked' : '' }}>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.code_branch_office') }}
                                    </th>
                                    <td>
                                        {{ $busine->code_branch_office }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.comercial_designation') }}
                                    </th>
                                    <td>
                                        {{ $busine->comercial_designation }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.location') }}
                                    </th>
                                    <td>
                                        {{ $busine->location }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.registration_date') }}
                                    </th>
                                    <td>
                                        {{ $busine->registration_date }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.duration') }}
                                    </th>
                                    <td>
                                        {{ $busine->duration }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.representative_legal') }}
                                    </th>
                                    <td>
                                        {{ $busine->representative_legal }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.email_business') }}
                                    </th>
                                    <td>
                                        {{ $busine->email_business }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.first_name_rl') }}
                                    </th>
                                    <td>
                                        {{ $busine->first_name_rl }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.last_name_rl') }}
                                    </th>
                                    <td>
                                        {{ $busine->last_name_rl }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.identity_card_rl') }}
                                    </th>
                                    <td>
                                        {{ $busine->identity_card_rl }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.type_identity_card') }}
                                    </th>
                                    <td>
                                        {{ App\Models\Busine::TYPE_IDENTITY_CARD_SELECT[$busine->type_identity_card] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.position') }}
                                    </th>
                                    <td>
                                        {{ $busine->position }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.email') }}
                                    </th>
                                    <td>
                                        {{ $busine->email }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.tomo') }}
                                    </th>
                                    <td>
                                        {{ $busine->tomo }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.folio') }}
                                    </th>
                                    <td>
                                        {{ $busine->folio }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.number') }}
                                    </th>
                                    <td>
                                        {{ $busine->number }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.employer_number_ivss') }}
                                    </th>
                                    <td>
                                        {{ $busine->employer_number_ivss }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.web') }}
                                    </th>
                                    <td>
                                        {{ $busine->web }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.phone') }}
                                    </th>
                                    <td>
                                        {{ $busine->phone }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.user_type') }}
                                    </th>
                                    <td>
                                        {{ $busine->user_type->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.company_types') }}
                                    </th>
                                    <td>
                                        {{ $busine->company_types->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.economic_activity') }}
                                    </th>
                                    <td>
                                        {{ $busine->economic_activity->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.economic_sectors') }}
                                    </th>
                                    <td>
                                        {{ $busine->economic_sectors->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.state') }}
                                    </th>
                                    <td>
                                        {{ $busine->state->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.busine.fields.country') }}
                                    </th>
                                    <td>
                                        {{ $busine->country->nombre ?? '' }}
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
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.busines.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection