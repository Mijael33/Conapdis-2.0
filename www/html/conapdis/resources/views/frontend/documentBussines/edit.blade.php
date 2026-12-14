@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.documentBussine.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.document-bussines.update", [$documentBussine->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label>{{ trans('cruds.documentBussine.fields.approved') }}</label>
                            <select class="form-control" name="approved" id="approved">
                                <option value disabled {{ old('approved', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\DocumentBussine::APPROVED_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('approved', $documentBussine->approved) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('approved'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('approved') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.documentBussine.fields.approved_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="registration_date">{{ trans('cruds.documentBussine.fields.registration_date') }}</label>
                            <input class="form-control date" type="text" name="registration_date" id="registration_date" value="{{ old('registration_date', $documentBussine->registration_date) }}">
                            @if($errors->has('registration_date'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('registration_date') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.documentBussine.fields.registration_date_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="document_requirement_id">{{ trans('cruds.documentBussine.fields.document_requirement') }}</label>
                            <select class="form-control select2" name="document_requirement_id" id="document_requirement_id">
                                @foreach($document_requirements as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('document_requirement_id') ? old('document_requirement_id') : $documentBussine->document_requirement->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('document_requirement'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('document_requirement') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.documentBussine.fields.document_requirement_helper') }}</span>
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