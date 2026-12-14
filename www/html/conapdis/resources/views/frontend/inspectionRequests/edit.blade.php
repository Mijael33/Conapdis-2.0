@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.inspectionRequest.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.inspection-requests.update", [$inspectionRequest->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label for="payroll_number">{{ trans('cruds.inspectionRequest.fields.payroll_number') }}</label>
                            <input class="form-control" type="text" name="payroll_number" id="payroll_number" value="{{ old('payroll_number', $inspectionRequest->payroll_number) }}">
                            @if($errors->has('payroll_number'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('payroll_number') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.payroll_number_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="file_number">{{ trans('cruds.inspectionRequest.fields.file_number') }}</label>
                            <input class="form-control" type="text" name="file_number" id="file_number" value="{{ old('file_number', $inspectionRequest->file_number) }}">
                            @if($errors->has('file_number'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('file_number') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.file_number_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="date">{{ trans('cruds.inspectionRequest.fields.date') }}</label>
                            <input class="form-control date" type="text" name="date" id="date" value="{{ old('date', $inspectionRequest->date) }}">
                            @if($errors->has('date'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('date') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.date_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="country_id">{{ trans('cruds.inspectionRequest.fields.country') }}</label>
                            <select class="form-control select2" name="country_id" id="country_id">
                                @foreach($countries as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('country_id') ? old('country_id') : $inspectionRequest->country->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('country'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('country') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.country_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="state_id">{{ trans('cruds.inspectionRequest.fields.state') }}</label>
                            <select class="form-control select2" name="state_id" id="state_id">
                                @foreach($states as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $inspectionRequest->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('state'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('state') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.state_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="municipality_id">{{ trans('cruds.inspectionRequest.fields.municipality') }}</label>
                            <select class="form-control select2" name="municipality_id" id="municipality_id">
                                @foreach($municipalities as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $inspectionRequest->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('municipality'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('municipality') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.municipality_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="parishe_id">{{ trans('cruds.inspectionRequest.fields.parishe') }}</label>
                            <select class="form-control select2" name="parishe_id" id="parishe_id">
                                @foreach($parishes as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('parishe_id') ? old('parishe_id') : $inspectionRequest->parishe->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('parishe'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('parishe') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.parishe_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="inspection_unit_id">{{ trans('cruds.inspectionRequest.fields.inspection_unit') }}</label>
                            <select class="form-control select2" name="inspection_unit_id" id="inspection_unit_id">
                                @foreach($inspection_units as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('inspection_unit_id') ? old('inspection_unit_id') : $inspectionRequest->inspection_unit->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('inspection_unit'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('inspection_unit') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.inspection_unit_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="bussine_id">{{ trans('cruds.inspectionRequest.fields.bussine') }}</label>
                            <select class="form-control select2" name="bussine_id" id="bussine_id">
                                @foreach($bussines as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('bussine_id') ? old('bussine_id') : $inspectionRequest->bussine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('bussine'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('bussine') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.inspectionRequest.fields.bussine_helper') }}</span>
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