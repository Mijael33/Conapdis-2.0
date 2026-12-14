@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.parish.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.parishes.update", [$parish->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label for="name">{{ trans('cruds.parish.fields.name') }}</label>
                            <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $parish->name) }}">
                            @if($errors->has('name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.parish.fields.name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="municipality_id">{{ trans('cruds.parish.fields.municipality') }}</label>
                            <select class="form-control select2" name="municipality_id" id="municipality_id">
                                @foreach($municipalities as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $parish->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('municipality'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('municipality') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.parish.fields.municipality_helper') }}</span>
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