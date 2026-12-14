@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.busine.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.busines.update", [$busine->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label for="company_name">{{ trans('cruds.busine.fields.company_name') }}</label>
                            <input class="form-control" type="text" name="company_name" id="company_name" value="{{ old('company_name', $busine->company_name) }}">
                            @if($errors->has('company_name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('company_name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.company_name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required">{{ trans('cruds.busine.fields.type_rif') }}</label>
                            <select class="form-control" name="type_rif" id="type_rif" required>
                                <option value disabled {{ old('type_rif', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\Busine::TYPE_RIF_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('type_rif', $busine->type_rif) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('type_rif'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('type_rif') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.type_rif_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="rif">{{ trans('cruds.busine.fields.rif') }}</label>
                            <input class="form-control" type="number" name="rif" id="rif" value="{{ old('rif', $busine->rif) }}" step="1" required>
                            @if($errors->has('rif'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('rif') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.rif_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <div>
                                <input type="hidden" name="is_major" value="0">
                                <input type="checkbox" name="is_major" id="is_major" value="1" {{ $busine->is_major || old('is_major', 0) === 1 ? 'checked' : '' }}>
                                <label for="is_major">{{ trans('cruds.busine.fields.is_major') }}</label>
                            </div>
                            @if($errors->has('is_major'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('is_major') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.is_major_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="code_branch_office">{{ trans('cruds.busine.fields.code_branch_office') }}</label>
                            <input class="form-control" type="number" name="code_branch_office" id="code_branch_office" value="{{ old('code_branch_office', $busine->code_branch_office) }}" step="1">
                            @if($errors->has('code_branch_office'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('code_branch_office') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.code_branch_office_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="comercial_designation">{{ trans('cruds.busine.fields.comercial_designation') }}</label>
                            <input class="form-control" type="text" name="comercial_designation" id="comercial_designation" value="{{ old('comercial_designation', $busine->comercial_designation) }}">
                            @if($errors->has('comercial_designation'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('comercial_designation') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.comercial_designation_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="location">{{ trans('cruds.busine.fields.location') }}</label>
                            <input class="form-control" type="text" name="location" id="location" value="{{ old('location', $busine->location) }}">
                            @if($errors->has('location'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('location') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.location_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="registration_date">{{ trans('cruds.busine.fields.registration_date') }}</label>
                            <input class="form-control date" type="text" name="registration_date" id="registration_date" value="{{ old('registration_date', $busine->registration_date) }}">
                            @if($errors->has('registration_date'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('registration_date') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.registration_date_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="duration">{{ trans('cruds.busine.fields.duration') }}</label>
                            <input class="form-control" type="text" name="duration" id="duration" value="{{ old('duration', $busine->duration) }}">
                            @if($errors->has('duration'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('duration') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.duration_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="representative_legal">{{ trans('cruds.busine.fields.representative_legal') }}</label>
                            <input class="form-control" type="text" name="representative_legal" id="representative_legal" value="{{ old('representative_legal', $busine->representative_legal) }}">
                            @if($errors->has('representative_legal'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('representative_legal') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.representative_legal_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="email_business">{{ trans('cruds.busine.fields.email_business') }}</label>
                            <input class="form-control" type="email" name="email_business" id="email_business" value="{{ old('email_business', $busine->email_business) }}" required>
                            @if($errors->has('email_business'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('email_business') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.email_business_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="first_name_rl">{{ trans('cruds.busine.fields.first_name_rl') }}</label>
                            <input class="form-control" type="text" name="first_name_rl" id="first_name_rl" value="{{ old('first_name_rl', $busine->first_name_rl) }}">
                            @if($errors->has('first_name_rl'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('first_name_rl') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.first_name_rl_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="last_name_rl">{{ trans('cruds.busine.fields.last_name_rl') }}</label>
                            <input class="form-control" type="text" name="last_name_rl" id="last_name_rl" value="{{ old('last_name_rl', $busine->last_name_rl) }}">
                            @if($errors->has('last_name_rl'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('last_name_rl') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.last_name_rl_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="identity_card_rl">{{ trans('cruds.busine.fields.identity_card_rl') }}</label>
                            <input class="form-control" type="number" name="identity_card_rl" id="identity_card_rl" value="{{ old('identity_card_rl', $busine->identity_card_rl) }}" step="1" required>
                            @if($errors->has('identity_card_rl'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('identity_card_rl') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.identity_card_rl_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('cruds.busine.fields.type_identity_card') }}</label>
                            <select class="form-control" name="type_identity_card" id="type_identity_card">
                                <option value disabled {{ old('type_identity_card', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\Busine::TYPE_IDENTITY_CARD_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('type_identity_card', $busine->type_identity_card) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('type_identity_card'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('type_identity_card') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.type_identity_card_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="position">{{ trans('cruds.busine.fields.position') }}</label>
                            <input class="form-control" type="text" name="position" id="position" value="{{ old('position', $busine->position) }}">
                            @if($errors->has('position'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('position') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.position_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="email">{{ trans('cruds.busine.fields.email') }}</label>
                            <input class="form-control" type="email" name="email" id="email" value="{{ old('email', $busine->email) }}">
                            @if($errors->has('email'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.email_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="tomo">{{ trans('cruds.busine.fields.tomo') }}</label>
                            <input class="form-control" type="number" name="tomo" id="tomo" value="{{ old('tomo', $busine->tomo) }}" step="1">
                            @if($errors->has('tomo'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('tomo') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.tomo_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="folio">{{ trans('cruds.busine.fields.folio') }}</label>
                            <input class="form-control" type="number" name="folio" id="folio" value="{{ old('folio', $busine->folio) }}" step="1">
                            @if($errors->has('folio'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('folio') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.folio_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="number">{{ trans('cruds.busine.fields.number') }}</label>
                            <input class="form-control" type="number" name="number" id="number" value="{{ old('number', $busine->number) }}" step="1">
                            @if($errors->has('number'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('number') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.number_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="employer_number_ivss">{{ trans('cruds.busine.fields.employer_number_ivss') }}</label>
                            <input class="form-control" type="number" name="employer_number_ivss" id="employer_number_ivss" value="{{ old('employer_number_ivss', $busine->employer_number_ivss) }}" step="1">
                            @if($errors->has('employer_number_ivss'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('employer_number_ivss') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.employer_number_ivss_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="web">{{ trans('cruds.busine.fields.web') }}</label>
                            <input class="form-control" type="text" name="web" id="web" value="{{ old('web', $busine->web) }}">
                            @if($errors->has('web'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('web') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.web_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="phone">{{ trans('cruds.busine.fields.phone') }}</label>
                            <input class="form-control" type="number" name="phone" id="phone" value="{{ old('phone', $busine->phone) }}" step="1">
                            @if($errors->has('phone'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('phone') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.phone_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="user_type_id">{{ trans('cruds.busine.fields.user_type') }}</label>
                            <select class="form-control select2" name="user_type_id" id="user_type_id">
                                @foreach($user_types as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('user_type_id') ? old('user_type_id') : $busine->user_type->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('user_type'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('user_type') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.user_type_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="company_types_id">{{ trans('cruds.busine.fields.company_types') }}</label>
                            <select class="form-control select2" name="company_types_id" id="company_types_id">
                                @foreach($company_types as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('company_types_id') ? old('company_types_id') : $busine->company_types->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('company_types'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('company_types') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.company_types_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="economic_activity_id">{{ trans('cruds.busine.fields.economic_activity') }}</label>
                            <select class="form-control select2" name="economic_activity_id" id="economic_activity_id">
                                @foreach($economic_activities as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('economic_activity_id') ? old('economic_activity_id') : $busine->economic_activity->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('economic_activity'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('economic_activity') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.economic_activity_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="economic_sectors_id">{{ trans('cruds.busine.fields.economic_sectors') }}</label>
                            <select class="form-control select2" name="economic_sectors_id" id="economic_sectors_id">
                                @foreach($economic_sectors as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('economic_sectors_id') ? old('economic_sectors_id') : $busine->economic_sectors->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('economic_sectors'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('economic_sectors') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.economic_sectors_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="state_id">{{ trans('cruds.busine.fields.state') }}</label>
                            <select class="form-control select2" name="state_id" id="state_id">
                                @foreach($states as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $busine->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('state'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('state') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.state_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="country_id">{{ trans('cruds.busine.fields.country') }}</label>
                            <select class="form-control select2" name="country_id" id="country_id">
                                @foreach($countries as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('country_id') ? old('country_id') : $busine->country->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('country'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('country') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.country_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="municipality_id">{{ trans('cruds.busine.fields.municipality') }}</label>
                            <select class="form-control select2" name="municipality_id" id="municipality_id">
                                @foreach($municipalities as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $busine->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('municipality'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('municipality') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.municipality_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="parishe_id">{{ trans('cruds.busine.fields.parishe') }}</label>
                            <select class="form-control select2" name="parishe_id" id="parishe_id">
                                @foreach($parishes as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('parishe_id') ? old('parishe_id') : $busine->parishe->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('parishe'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('parishe') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.busine.fields.parishe_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-danger" type="submit">
                                {{ trans('global.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection