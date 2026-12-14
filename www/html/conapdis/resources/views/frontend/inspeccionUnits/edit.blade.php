@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.inspeccionUnit.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.inspeccion-units.update", [$inspeccionUnit->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label for="name">{{ trans('cruds.inspeccionUnit.fields.name') }}</label>
                            <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $inspeccionUnit->name) }}">
                            @if($errors->has('name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="providence_administrative">{{ trans('cruds.inspeccionUnit.fields.providence_administrative') }}</label>
                            <input class="form-control" type="text" name="providence_administrative" id="providence_administrative" value="{{ old('providence_administrative', $inspeccionUnit->providence_administrative) }}">
                            @if($errors->has('providence_administrative'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('providence_administrative') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.providence_administrative_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="providence_date">{{ trans('cruds.inspeccionUnit.fields.providence_date') }}</label>
                            <input class="form-control" type="text" name="providence_date" id="providence_date" value="{{ old('providence_date', $inspeccionUnit->providence_date) }}">
                            @if($errors->has('providence_date'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('providence_date') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.providence_date_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="coordinator_name">{{ trans('cruds.inspeccionUnit.fields.coordinator_name') }}</label>
                            <input class="form-control" type="text" name="coordinator_name" id="coordinator_name" value="{{ old('coordinator_name', $inspeccionUnit->coordinator_name) }}">
                            @if($errors->has('coordinator_name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('coordinator_name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.coordinator_name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('cruds.inspeccionUnit.fields.type_unit') }}</label>
                            <select class="form-control" name="type_unit" id="type_unit">
                                <option value disabled {{ old('type_unit', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\InspeccionUnit::TYPE_UNIT_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('type_unit', $inspeccionUnit->type_unit) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('type_unit'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('type_unit') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.type_unit_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="country_id">{{ trans('cruds.inspeccionUnit.fields.country') }}</label>
                            <select class="form-control select2" name="country_id" id="country_id">
                                @foreach($countries as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('country_id') ? old('country_id') : $inspeccionUnit->country->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('country'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('country') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.country_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="state_id">{{ trans('cruds.inspeccionUnit.fields.state') }}</label>
                            <select class="form-control select2" name="state_id" id="state_id">
                                @foreach($states as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $inspeccionUnit->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('state'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('state') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.state_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="municipality_id">{{ trans('cruds.inspeccionUnit.fields.municipality') }}</label>
                            <select class="form-control select2" name="municipality_id" id="municipality_id">
                                @foreach($municipalities as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $inspeccionUnit->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('municipality'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('municipality') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.municipality_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="user_id">{{ trans('cruds.inspeccionUnit.fields.user') }}</label>
                            <select class="form-control select2" name="user_id" id="user_id">
                                @foreach($users as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('user_id') ? old('user_id') : $inspeccionUnit->user->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('user'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('user') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspeccionUnit.fields.user_helper') }}</span>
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