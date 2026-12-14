@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.busine.title_singular') }}
        <a href="{{ route('admin.busines.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.busines.update", [$busine->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="company_name">{{ trans('cruds.busine.fields.company_name') }}</label>
                <input class="form-control {{ $errors->has('company_name') ? 'is-invalid' : '' }}" type="text" name="company_name" id="company_name" disabled value="{{ old('company_name', $busine->company_name) }}">
                @if($errors->has('company_name'))
                <div class="invalid-feedback">
                    {{ $errors->first('company_name') }}
                </div>
                @endif

            </div>

            <div class="form-group">
                <label class="required" for="rif">{{ trans('cruds.busine.fields.rif') }}</label>
                <input class="form-control {{ $errors->has('rif') ? 'is-invalid' : '' }}" type="text" name="rif" id="rif" value="{{ old('rif', $busine->rif) }}" step="1" disabled required>
                @if($errors->has('rif'))
                <div class="invalid-feedback">
                    {{ $errors->first('rif') }}
                </div>
                @endif

            </div>

            <div class="form-group">
                <label for="comercial_designation">Objeto de la Empresa</label>
                <input class="form-control {{ $errors->has('comercial_designation') ? 'is-invalid' : '' }}" type="text" name="comercial_designation" disabled id="comercial_designation" value="{{ old('comercial_designation', $busine->comercial_designation) }}">
                @if($errors->has('comercial_designation'))
                <div class="invalid-feedback">
                    {{ $errors->first('comercial_designation') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="location">{{ trans('cruds.busine.fields.location') }}</label>
                <input class="form-control {{ $errors->has('location') ? 'is-invalid' : '' }}" type="text" name="location" id="location" disabled value="{{ old('location', $busine->location) }}">
                @if($errors->has('location'))
                <div class="invalid-feedback">
                    {{ $errors->first('location') }}
                </div>
                @endif

            </div>


            <div class="form-group">
                <label class="required" for="email_business">{{ trans('cruds.busine.fields.email_business') }}</label>
                <input class="form-control {{ $errors->has('email_business') ? 'is-invalid' : '' }}" type="email" name="email_r" id="email" value="{{ old('email', $busine->email_r) }}" required disabled>
                @if($errors->has('email_business'))
                <div class="invalid-feedback">
                    {{ $errors->first('email_business') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="first_name_rl">{{ trans('cruds.busine.fields.first_name_rl') }}</label>
                <input class="form-control {{ $errors->has('first_name_rl') ? 'is-invalid' : '' }}" type="text" name="first_name_rl" id="first_name_rl" value="{{ old('first_name_rl', $busine->first_name_rl) }}" disabled>
                @if($errors->has('first_name_rl'))
                <div class="invalid-feedback">
                    {{ $errors->first('first_name_rl') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="last_name_rl">{{ trans('cruds.busine.fields.last_name_rl') }}</label>
                <input class="form-control {{ $errors->has('last_name_rl') ? 'is-invalid' : '' }}" type="text" name="last_name_rl" id="last_name_rl" value="{{ old('last_name_rl', $busine->last_name_rl) }}" disabled>
                @if($errors->has('last_name_rl'))
                <div class="invalid-feedback">
                    {{ $errors->first('last_name_rl') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label class="required" for="identity_card_rl">{{ trans('cruds.busine.fields.identity_card_rl') }}</label>
                <input class="form-control {{ $errors->has('identity_card_rl') ? 'is-invalid' : '' }}" type="number" name="identity_card_rl" id="identity_card_rl" value="{{ old('identity_card_rl', $busine->identity_card_rl) }}" step="1" required disabled>
                @if($errors->has('identity_card_rl'))
                <div class="invalid-feedback">
                    {{ $errors->first('identity_card_rl') }}
                </div>
                @endif

            </div>

            <div class="form-group">
                <label class="required" for="email_rl">Email Representante Legal</label>
                <input class="form-control {{ $errors->has('email_rl') ? 'is-invalid' : '' }}" type="email" name="email_rl" id="email_rl" value="{{ old('email_rl', $busine->email_rl) }}" required disabled>
                @if($errors->has('email_rl'))
                <div class="invalid-feedback">
                    {{ $errors->first('email_rl') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="position">{{ trans('cruds.busine.fields.position') }}</label>
                <input class="form-control {{ $errors->has('position') ? 'is-invalid' : '' }}" type="text" name="cargo_representante_legal" id="cargo_representante_legal" value="{{ old('cargo_representante_legal', $busine->cargo_representante_legal) }}" disabled>
                @if($errors->has('position'))
                <div class="invalid-feedback">
                    {{ $errors->first('position') }}
                </div>
                @endif

            </div>

            <div class="form-group">
                <label for="tomo">{{ trans('cruds.busine.fields.tomo') }}</label>
                <input class="form-control {{ $errors->has('tomo') ? 'is-invalid' : '' }}" type="text" name="tomo" id="tomo" value="{{ old('tomo', $busine->tomo) }}" step="1" disabled>
                @if($errors->has('tomo'))
                <div class="invalid-feedback">
                    {{ $errors->first('tomo') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="folio">{{ trans('cruds.busine.fields.folio') }}</label>
                <input class="form-control {{ $errors->has('folio') ? 'is-invalid' : '' }}" type="text" name="folio" id="folio" value="{{ old('folio', $busine->folio) }}" step="1" disabled>
                @if($errors->has('folio'))
                <div class="invalid-feedback">
                    {{ $errors->first('folio') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="number">{{ trans('cruds.busine.fields.number') }}</label>
                <input class="form-control {{ $errors->has('number') ? 'is-invalid' : '' }}" type="text" name="number" id="number" value="{{ old('number', $busine->number) }}" step="1" disabled>
                @if($errors->has('number'))
                <div class="invalid-feedback">
                    {{ $errors->first('number') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="employer_number_ivss">{{ trans('cruds.busine.fields.employer_number_ivss') }}</label>
                <input class="form-control {{ $errors->has('employer_number_ivss') ? 'is-invalid' : '' }}" type="number" name="employer_number_ivss" id="employer_number_ivss" value="{{ old('employer_number_ivss', $busine->employer_number_ivss) }}" step="1" disabled>
                @if($errors->has('employer_number_ivss'))
                <div class="invalid-feedback">
                    {{ $errors->first('employer_number_ivss') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="web">{{ trans('cruds.busine.fields.web') }}</label>
                <input class="form-control {{ $errors->has('web') ? 'is-invalid' : '' }}" type="text" name="web" id="web" value="{{ old('web', $busine->web) }}" disabled>
                @if($errors->has('web'))
                <div class="invalid-feedback">
                    {{ $errors->first('web') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="phone">{{ trans('cruds.busine.fields.phone') }}</label>
                <input class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" type="number" name="phone" id="phone" value="{{ old('phone', $busine->phone) }}" disabled>
                @if($errors->has('phone'))
                <div class="invalid-feedback">
                    {{ $errors->first('phone') }}
                </div>
                @endif

            </div>

            <div class="form-group">
                <label for="company_types_id">{{ trans('cruds.busine.fields.company_types') }}</label>
                <select class="form-control select2 {{ $errors->has('company_types') ? 'is-invalid' : '' }}" name="company_types_id" id="company_types_id" disabled>
                    @foreach($company_types as $id => $entry)
                    <option value="{{ $id }}" {{ (old('company_types_id') ? old('company_types_id') : $busine->company_types->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('company_types'))
                <div class="invalid-feedback">
                    {{ $errors->first('company_types') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="economic_activity_id">{{ trans('cruds.busine.fields.economic_activity') }}</label>
                <select class="form-control select2 {{ $errors->has('economic_activity') ? 'is-invalid' : '' }}" name="economic_activity_id" id="economic_activity_id" disabled>
                    @foreach($economic_activities as $id => $entry)
                    <option value="{{ $id }}" {{ (old('economic_activity_id') ? old('economic_activity_id') : $busine->economic_activity->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('economic_activity'))
                <div class="invalid-feedback">
                    {{ $errors->first('economic_activity') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="economic_sectors_id">{{ trans('cruds.busine.fields.economic_sectors') }}</label>
                <select class="form-control select2 {{ $errors->has('economic_sectors') ? 'is-invalid' : '' }}" name="economic_sectors_id" id="economic_sectors_id" disabled>
                    @foreach($economic_sectors as $id => $entry)
                    <option value="{{ $id }}" {{ (old('economic_sectors_id') ? old('economic_sectors_id') : $busine->economic_sectors->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('economic_sectors'))
                <div class="invalid-feedback">
                    {{ $errors->first('economic_sectors') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="country_id">{{ trans('cruds.busine.fields.country') }}</label>
                <select class="form-control select2 {{ $errors->has('country') ? 'is-invalid' : '' }}" name="country_id" id="country_id" disabled>

                    <option value="1">Venezuela</option>

                </select>
                @if($errors->has('country'))
                <div class="invalid-feedback">
                    {{ $errors->first('country') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="state_id">{{ trans('cruds.busine.fields.state') }}</label>
                <select class="form-control select2 {{ $errors->has('state') ? 'is-invalid' : '' }}" name="state_id" id="state_id" disabled>
                    @foreach($states as $id => $entry)
                    <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $busine->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('state'))
                <div class="invalid-feedback">
                    {{ $errors->first('state') }}
                </div>
                @endif

            </div>
    
            <div class="form-group">
                <label for="municipality_id">{{ trans('cruds.busine.fields.municipality') }}</label>
                <select class="form-control select2 {{ $errors->has('municipality') ? 'is-invalid' : '' }}" name="municipality_id" id="municipality_id" disabled>
                    @foreach($municipalities as $id => $entry)
                    <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $busine->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('municipality'))
                <div class="invalid-feedback">
                    {{ $errors->first('municipality') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="parishe_id">{{ trans('cruds.busine.fields.parishe') }}</label>
                <select class="form-control select2 {{ $errors->has('parishe') ? 'is-invalid' : '' }}" name="parishe_id" id="parishe_id" disabled>
                    @foreach($parishes as $id => $entry)
                    <option value="{{ $id }}" {{ (old('parishe_id') ? old('parishe_id') : $busine->parishe->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('parishe'))
                <div class="invalid-feedback">
                    {{ $errors->first('parishe') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <button class="btn btn-success" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection