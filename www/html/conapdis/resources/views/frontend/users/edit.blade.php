@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.user.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.users.update", [$user->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label class="required" for="name">{{ trans('cruds.user.fields.name') }}</label>
                            <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                            @if($errors->has('name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="last_name">{{ trans('cruds.user.fields.last_name') }}</label>
                            <input class="form-control" type="text" name="last_name" id="last_name" value="{{ old('last_name', $user->last_name) }}">
                            @if($errors->has('last_name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('last_name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.last_name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="email">{{ trans('cruds.user.fields.email') }}</label>
                            <input class="form-control" type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                            @if($errors->has('email'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.email_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="password">{{ trans('cruds.user.fields.password') }}</label>
                            <input class="form-control" type="password" name="password" id="password">
                            @if($errors->has('password'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('password') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.password_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="roles">{{ trans('cruds.user.fields.roles') }}</label>
                            <div style="padding-bottom: 4px">
                                <span class="btn btn-info btn-xs select-all" style="border-radius: 0">{{ trans('global.select_all') }}</span>
                                <span class="btn btn-info btn-xs deselect-all" style="border-radius: 0">{{ trans('global.deselect_all') }}</span>
                            </div>
                            <select class="form-control select2" name="roles[]" id="roles" multiple required>
                                @foreach($roles as $id => $role)
                                    <option value="{{ $id }}" {{ (in_array($id, old('roles', [])) || $user->roles->contains($id)) ? 'selected' : '' }}>{{ $role }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('roles'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('roles') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.roles_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('cruds.user.fields.type_document') }}</label>
                            <select class="form-control" name="type_document" id="type_document">
                                <option value disabled {{ old('type_document', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\User::TYPE_DOCUMENT_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('type_document', $user->type_document) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('type_document'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('type_document') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.type_document_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="number_document_identity">{{ trans('cruds.user.fields.number_document_identity') }}</label>
                            <input class="form-control" type="number" name="number_document_identity" id="number_document_identity" value="{{ old('number_document_identity', $user->number_document_identity) }}" step="1" required>
                            @if($errors->has('number_document_identity'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('number_document_identity') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.number_document_identity_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="phone">{{ trans('cruds.user.fields.phone') }}</label>
                            <input class="form-control" type="number" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" step="1">
                            @if($errors->has('phone'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('phone') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.phone_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="address">{{ trans('cruds.user.fields.address') }}</label>
                            <textarea class="form-control" name="address" id="address">{{ old('address', $user->address) }}</textarea>
                            @if($errors->has('address'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('address') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.address_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="type_rif">{{ trans('cruds.user.fields.type_rif') }}</label>
                            <input class="form-control" type="text" name="type_rif" id="type_rif" value="{{ old('type_rif', $user->type_rif) }}">
                            @if($errors->has('type_rif'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('type_rif') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.type_rif_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="rif">{{ trans('cruds.user.fields.rif') }}</label>
                            <input class="form-control" type="text" name="rif" id="rif" value="{{ old('rif', $user->rif) }}">
                            @if($errors->has('rif'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('rif') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.rif_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="birthdate">{{ trans('cruds.user.fields.birthdate') }}</label>
                            <input class="form-control date" type="text" name="birthdate" id="birthdate" value="{{ old('birthdate', $user->birthdate) }}">
                            @if($errors->has('birthdate'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('birthdate') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.birthdate_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <div>
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $user->is_active || old('is_active', 0) === 1 ? 'checked' : '' }}>
                                <label for="is_active">{{ trans('cruds.user.fields.is_active') }}</label>
                            </div>
                            @if($errors->has('is_active'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('is_active') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.is_active_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="country_id">{{ trans('cruds.user.fields.country') }}</label>
                            <select class="form-control select2" name="country_id" id="country_id">
                                @foreach($countries as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('country_id') ? old('country_id') : $user->country->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('country'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('country') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.country_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="state_id">{{ trans('cruds.user.fields.state') }}</label>
                            <select class="form-control select2" name="state_id" id="state_id">
                                @foreach($states as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $user->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('state'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('state') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.state_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="municipality_id">{{ trans('cruds.user.fields.municipality') }}</label>
                            <select class="form-control select2" name="municipality_id" id="municipality_id">
                                @foreach($municipalities as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $user->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('municipality'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('municipality') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.municipality_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="position_id">{{ trans('cruds.user.fields.position') }}</label>
                            <select class="form-control select2" name="position_id" id="position_id">
                                @foreach($positions as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('position_id') ? old('position_id') : $user->position->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('position'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('position') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.position_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="parishe_id">{{ trans('cruds.user.fields.parishe') }}</label>
                            <select class="form-control select2" name="parishe_id" id="parishe_id">
                                @foreach($parishes as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('parishe_id') ? old('parishe_id') : $user->parishe->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('parishe'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('parishe') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.user.fields.parishe_helper') }}</span>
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