@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.inspectionRequest.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.inspection-requests.update", [$inspectionRequest->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="payroll_number">{{ trans('cruds.inspectionRequest.fields.payroll_number') }}</label>
                <input class="form-control {{ $errors->has('payroll_number') ? 'is-invalid' : '' }}" type="text" name="payroll_number" id="payroll_number" value="{{ old('payroll_number', $inspectionRequest->payroll_number) }}">
                @if($errors->has('payroll_number'))
                    <div class="invalid-feedback">
                        {{ $errors->first('payroll_number') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="file_number">{{ trans('cruds.inspectionRequest.fields.file_number') }}</label>
                <input class="form-control {{ $errors->has('file_number') ? 'is-invalid' : '' }}" type="text" name="file_number" id="file_number" value="{{ old('file_number', $inspectionRequest->file_number) }}">
                @if($errors->has('file_number'))
                    <div class="invalid-feedback">
                        {{ $errors->first('file_number') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="date">{{ trans('cruds.inspectionRequest.fields.date') }}</label>
                <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="date" name="date" id="date" value="{{ old('date', $inspectionRequest->date) }}">
                @if($errors->has('date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="country_id">{{ trans('cruds.inspectionRequest.fields.country') }}</label>
                <select class="form-control select2 {{ $errors->has('country') ? 'is-invalid' : '' }}" name="country_id" id="country_id">
                <option value="1" >Venezuela</option>
                </select>
                @if($errors->has('country'))
                    <div class="invalid-feedback">
                        {{ $errors->first('country') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="state_id">{{ trans('cruds.inspectionRequest.fields.state') }}</label>
                <select class="form-control select2 {{ $errors->has('state') ? 'is-invalid' : '' }}" name="state_id" id="state_id">
                    @foreach($states as $id => $entry)
                        <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $inspectionRequest->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('state'))
                    <div class="invalid-feedback">
                        {{ $errors->first('state') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="municipality_id">{{ trans('cruds.inspectionRequest.fields.municipality') }}</label>
                <select class="form-control select2 {{ $errors->has('municipality') ? 'is-invalid' : '' }}" name="municipality_id" id="municipality_id">
                    @foreach($municipalities as $id => $entry)
                        <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $inspectionRequest->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('municipality'))
                    <div class="invalid-feedback">
                        {{ $errors->first('municipality') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="parishe_id">{{ trans('cruds.inspectionRequest.fields.parishe') }}</label>
                <select class="form-control select2 {{ $errors->has('parishe') ? 'is-invalid' : '' }}" name="parishe_id" id="parishe_id">
                    @foreach($parishes as $id => $entry)
                        <option value="{{ $id }}" {{ (old('parishe_id') ? old('parishe_id') : $inspectionRequest->parishe->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('parishe'))
                    <div class="invalid-feedback">
                        {{ $errors->first('parishe') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="inspection_unit_id">{{ trans('cruds.inspectionRequest.fields.inspection_unit') }}</label>
                <select class="form-control select2 {{ $errors->has('inspection_unit') ? 'is-invalid' : '' }}" name="inspection_unit_id" id="inspection_unit_id">
                    @foreach($inspection_units as $id => $entry)
                        <option value="{{ $id }}" {{ (old('inspection_unit_id') ? old('inspection_unit_id') : $inspectionRequest->inspection_unit->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('inspection_unit'))
                    <div class="invalid-feedback">
                        {{ $errors->first('inspection_unit') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="bussine_id">{{ trans('cruds.inspectionRequest.fields.bussine') }}</label>
                <select class="form-control select2 {{ $errors->has('bussine') ? 'is-invalid' : '' }}" name="bussine_id" id="bussine_id">
                    @foreach($bussines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('bussine_id') ? old('bussine_id') : $inspectionRequest->bussine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('bussine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('bussine') }}
                    </div>
                @endif
                
            </div>
            <div class="form-group">
                <button class="btn btn-light-success font-weight-bold mr-1 mb-1r" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection
@section('scripts')
<script>
    
    $('#state_id').on('change', function () { 
        var state_id = $('#state_id').val();  

        $.ajax({
            dataType: "json",
            url: "/admin/municipalities/" + state_id + '/for_state',
            success: function (datos) {
                
                if (datos == 0) {
                    showAlert("Municipios", "No hay municipios registrados para este estado!!!");
                }
                $('#municipality_id').empty();
                $("#municipality_id").append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $("#municipality_id").append('<option value="' + datos[i].id + '">' + datos[i].name + '</option>');
                };
            } //fin de success
        });
    });
    $('#municipality_id').on('change', function () { 
        var municipality_id = $('#municipality_id').val();  

        $.ajax({
            dataType: "json",
            url: "/admin/parishes/" + municipality_id + '/for_municipio',
            success: function (datos) {
                
                if (datos == 0) {
                    showAlert("Parroquias", "No hay Parroquias registrados para este municipio!!!");
                }
                $('#parishe_id').empty();
                $("#parishe_id").append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $("#parishe_id").append('<option value="' + datos[i].id + '">' + datos[i].name + '</option>');
                };
            } //fin de success
        });
    });
</script>
@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/fiscalizacion/inspection-request.js') }}"></script>
@endsection