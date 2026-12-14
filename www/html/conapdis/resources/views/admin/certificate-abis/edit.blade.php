@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.certificateAbi.title_singular') }}
        <a href="{{ route('admin.certificate-abis.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.certificate-abis.update", [$certificateAbi->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="busine_id">{{ trans('cruds.certificateAbi.fields.busine') }}</label>
                <select class="form-control select2 {{ $errors->has('busine') ? 'is-invalid' : '' }}" name="busine_id" id="busine_id">
                    @foreach($busines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('busine_id') ? old('busine_id') : $certificateAbi->busine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('busine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('busine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.certificateAbi.fields.busine_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="user_id_inspector_id">{{ trans('cruds.certificateAbi.fields.user_id_inspector') }}</label>
                <select class="form-control select2 {{ $errors->has('user_id_inspector') ? 'is-invalid' : '' }}" name="user_id_inspector_id" id="user_id_inspector_id">
                    @foreach($user_id_inspectors as $id => $entry)
                        <option value="{{ $id }}" {{ (old('user_id_inspector_id') ? old('user_id_inspector_id') : $certificateAbi->user_id_inspector->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('user_id_inspector'))
                    <div class="invalid-feedback">
                        {{ $errors->first('user_id_inspector') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.certificateAbi.fields.user_id_inspector_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date_certificate">{{ trans('cruds.certificateAbi.fields.date_certificate') }}</label>
                <input class="form-control date {{ $errors->has('date_certificate') ? 'is-invalid' : '' }}" type="text" name="date_certificate" id="date_certificate" value="{{ old('date_certificate', $certificateAbi->date_certificate) }}">
                @if($errors->has('date_certificate'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date_certificate') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.certificateAbi.fields.date_certificate_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="due_date">{{ trans('cruds.certificateAbi.fields.due_date') }}</label>
                <input class="form-control date {{ $errors->has('due_date') ? 'is-invalid' : '' }}" type="text" name="due_date" id="due_date" value="{{ old('due_date', $certificateAbi->due_date) }}">
                @if($errors->has('due_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('due_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.certificateAbi.fields.due_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="number_certificate">{{ trans('cruds.certificateAbi.fields.number_certificate') }}</label>
                <input class="form-control {{ $errors->has('number_certificate') ? 'is-invalid' : '' }}" type="text" name="number_certificate" id="number_certificate" value="{{ old('number_certificate', $certificateAbi->number_certificate) }}">
                @if($errors->has('number_certificate'))
                    <div class="invalid-feedback">
                        {{ $errors->first('number_certificate') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.certificateAbi.fields.number_certificate_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-light-success font-weight-bold mr-1 mb-1" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection