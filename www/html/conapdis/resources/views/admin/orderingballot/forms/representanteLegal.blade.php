<form id="repreLegal" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="id" name="id">
        <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form patient_id"  name="patient_id" >
    </div>
    @csrf
    <div class="form-group col-lg-6">
        <label for="date">a Nombre</label>
        <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ old('') }}">
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">b. Apellido</label>
        <input class="form-control date {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ old('') }}">
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">c. C.I.Nº</label>
        <input class="form-control date {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ old('') }}">
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">d. Cargo</label>
        <input class="form-control date {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ old('') }}">
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
</form>