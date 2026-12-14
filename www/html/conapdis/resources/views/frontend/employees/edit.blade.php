@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.employee.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.employees.update", [$employee->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label for="administrative_ruling">{{ trans('cruds.employee.fields.administrative_ruling') }}</label>
                            <input class="form-control" type="text" name="administrative_ruling" id="administrative_ruling" value="{{ old('administrative_ruling', $employee->administrative_ruling) }}">
                            @if($errors->has('administrative_ruling'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('administrative_ruling') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.employee.fields.administrative_ruling_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="providence_date">{{ trans('cruds.employee.fields.providence_date') }}</label>
                            <input class="form-control date" type="text" name="providence_date" id="providence_date" value="{{ old('providence_date', $employee->providence_date) }}">
                            @if($errors->has('providence_date'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('providence_date') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.employee.fields.providence_date_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="inspeccion_unit_id">{{ trans('cruds.employee.fields.inspeccion_unit') }}</label>
                            <select class="form-control select2" name="inspeccion_unit_id" id="inspeccion_unit_id">
                                @foreach($inspeccion_units as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('inspeccion_unit_id') ? old('inspeccion_unit_id') : $employee->inspeccion_unit->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('inspeccion_unit'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('inspeccion_unit') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.employee.fields.inspeccion_unit_helper') }}</span>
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