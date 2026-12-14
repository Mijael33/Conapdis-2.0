@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.guideInspection.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.guide-inspections.update", [$guideInspection->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="num_guia">{{ trans('cruds.guideInspection.fields.num_guia') }}</label>
                <input class="form-control {{ $errors->has('num_guia') ? 'is-invalid' : '' }}" type="number" name="num_guia" id="num_guia" value="{{ old('num_guia', $guideInspection->num_guia) }}" step="1">
                @if($errors->has('num_guia'))
                    <div class="invalid-feedback">
                        {{ $errors->first('num_guia') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.num_guia_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date_inspection">{{ trans('cruds.guideInspection.fields.date_inspection') }}</label>
                <input class="form-control date {{ $errors->has('date_inspection') ? 'is-invalid' : '' }}" type="text" name="date_inspection" id="date_inspection" value="{{ old('date_inspection', $guideInspection->date_inspection) }}">
                @if($errors->has('date_inspection'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date_inspection') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.date_inspection_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="inspection_unit_id">{{ trans('cruds.guideInspection.fields.inspection_unit') }}</label>
                <select class="form-control select2 {{ $errors->has('inspection_unit') ? 'is-invalid' : '' }}" name="inspection_unit_id" id="inspection_unit_id">
                    @foreach($inspection_units as $id => $entry)
                        <option value="{{ $id }}" {{ (old('inspection_unit_id') ? old('inspection_unit_id') : $guideInspection->inspection_unit->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('inspection_unit'))
                    <div class="invalid-feedback">
                        {{ $errors->first('inspection_unit') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.inspection_unit_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="inspection_request_id">{{ trans('cruds.guideInspection.fields.inspection_request') }}</label>
                <select class="form-control select2 {{ $errors->has('inspection_request') ? 'is-invalid' : '' }}" name="inspection_request_id" id="inspection_request_id">
                    @foreach($inspection_requests as $id => $entry)
                        <option value="{{ $id }}" {{ (old('inspection_request_id') ? old('inspection_request_id') : $guideInspection->inspection_request->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('inspection_request'))
                    <div class="invalid-feedback">
                        {{ $errors->first('inspection_request') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.inspection_request_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="busine_id">{{ trans('cruds.guideInspection.fields.busine') }}</label>
                <select class="form-control select2 {{ $errors->has('busine') ? 'is-invalid' : '' }}" name="busine_id" id="busine_id">
                    @foreach($busines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('busine_id') ? old('busine_id') : $guideInspection->busine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('busine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('busine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.busine_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="user_id">{{ trans('cruds.guideInspection.fields.user') }}</label>
                <select class="form-control select2 {{ $errors->has('user') ? 'is-invalid' : '' }}" name="user_id" id="user_id">
                    @foreach($users as $id => $entry)
                        <option value="{{ $id }}" {{ (old('user_id') ? old('user_id') : $guideInspection->user->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('user'))
                    <div class="invalid-feedback">
                        {{ $errors->first('user') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.user_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="name_admin_designe">{{ trans('cruds.guideInspection.fields.name_admin_designe') }}</label>
                <input class="form-control {{ $errors->has('name_admin_designe') ? 'is-invalid' : '' }}" type="text" name="name_admin_designe" id="name_admin_designe" value="{{ old('name_admin_designe', $guideInspection->name_admin_designe) }}">
                @if($errors->has('name_admin_designe'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name_admin_designe') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.name_admin_designe_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="last_name_admin_designe">{{ trans('cruds.guideInspection.fields.last_name_admin_designe') }}</label>
                <input class="form-control {{ $errors->has('last_name_admin_designe') ? 'is-invalid' : '' }}" type="text" name="last_name_admin_designe" id="last_name_admin_designe" value="{{ old('last_name_admin_designe', $guideInspection->last_name_admin_designe) }}">
                @if($errors->has('last_name_admin_designe'))
                    <div class="invalid-feedback">
                        {{ $errors->first('last_name_admin_designe') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.last_name_admin_designe_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="identity_card_admin">{{ trans('cruds.guideInspection.fields.identity_card_admin') }}</label>
                <input class="form-control {{ $errors->has('identity_card_admin') ? 'is-invalid' : '' }}" type="text" name="identity_card_admin" id="identity_card_admin" value="{{ old('identity_card_admin', $guideInspection->identity_card_admin) }}">
                @if($errors->has('identity_card_admin'))
                    <div class="invalid-feedback">
                        {{ $errors->first('identity_card_admin') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.identity_card_admin_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="position_id">{{ trans('cruds.guideInspection.fields.position') }}</label>
                <select class="form-control select2 {{ $errors->has('position') ? 'is-invalid' : '' }}" name="position_id" id="position_id">
                    @foreach($positions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('position_id') ? old('position_id') : $guideInspection->position->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('position'))
                    <div class="invalid-feedback">
                        {{ $errors->first('position') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.position_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="phone_admin">{{ trans('cruds.guideInspection.fields.phone_admin') }}</label>
                <input class="form-control {{ $errors->has('phone_admin') ? 'is-invalid' : '' }}" type="text" name="phone_admin" id="phone_admin" value="{{ old('phone_admin', $guideInspection->phone_admin) }}">
                @if($errors->has('phone_admin'))
                    <div class="invalid-feedback">
                        {{ $errors->first('phone_admin') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.phone_admin_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="email_admin">{{ trans('cruds.guideInspection.fields.email_admin') }}</label>
                <input class="form-control {{ $errors->has('email_admin') ? 'is-invalid' : '' }}" type="email" name="email_admin" id="email_admin" value="{{ old('email_admin', $guideInspection->email_admin) }}">
                @if($errors->has('email_admin'))
                    <div class="invalid-feedback">
                        {{ $errors->first('email_admin') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.email_admin_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="occupation_type_id">{{ trans('cruds.guideInspection.fields.occupation_type') }}</label>
                <select class="form-control select2 {{ $errors->has('occupation_type') ? 'is-invalid' : '' }}" name="occupation_type_id" id="occupation_type_id">
                    @foreach($occupation_types as $id => $entry)
                        <option value="{{ $id }}" {{ (old('occupation_type_id') ? old('occupation_type_id') : $guideInspection->occupation_type->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('occupation_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('occupation_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.occupation_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="expedient_id">{{ trans('cruds.guideInspection.fields.expedient') }}</label>
                <select class="form-control select2 {{ $errors->has('expedient') ? 'is-invalid' : '' }}" name="expedient_id" id="expedient_id">
                    @foreach($expedients as $id => $entry)
                        <option value="{{ $id }}" {{ (old('expedient_id') ? old('expedient_id') : $guideInspection->expedient->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('expedient'))
                    <div class="invalid-feedback">
                        {{ $errors->first('expedient') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideInspection.fields.expedient_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection