<div class="row">
    <input class="form-control" type="hidden" name="created_by_id" id="created_by_id" value="{{ Auth::user()->id }}" required>
    <div class="col-md-6">
        <div class="form-group">
            <label class="required" for="name">{{ trans('cruds.task.fields.name') }}</label>
            <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $task->name) }}" required>
            @if($errors->has('name'))
            <div class="invalid-feedback">
                {{ $errors->first('name') }}
            </div>
            @endif
            <span class="help-block">{{ trans('cruds.task.fields.name_helper') }}</span>
        </div>
    </div>
    <!--  <div class="col-md-6">
        <div class="form-group">
            <label for="description">{{ trans('cruds.task.fields.description') }}</label>
            <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description" id="description">{{ old('description', $task->description) }}</textarea>
            @if($errors->has('description'))
            <div class="invalid-feedback">
                {{ $errors->first('description') }}
            </div>
            @endif
            <span class="help-block">{{ trans('cruds.task.fields.description_helper') }}</span>
        </div>
    </div> -->
    <!--  <div class="col-md-6">
        <div class="form-group">
            <label class="required" for="status_id">{{ trans('cruds.task.fields.status') }}</label>
            <select class="form-control select2 {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status_id" id="status_id" required>
                @foreach($statuses as $id => $entry)
                <option value="{{ $id }}" {{ (old('status_id') ? old('status_id') : $task->status->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                @endforeach
            </select>
            @if($errors->has('status'))
            <div class="invalid-feedback">
                {{ $errors->first('status') }}
            </div>
            @endif
            <span class="help-block">{{ trans('cruds.task.fields.status_helper') }}</span>
        </div>
    </div> -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="tags">{{ trans('cruds.task.fields.tag') }}</label>
            <select class="form-control select2 {{ $errors->has('tags') ? 'is-invalid' : '' }}" name="tags" id="tags">
                <option value="">Seleccione...</option>
                @foreach($tags as $id => $tag)
                <option value="{{ $tag['id'] }}" {{ (in_array($tag['id'], old('tags', [])) || $task->tags->contains($tag['id'])) ? 'selected' : '' }}>{{ $tag['name'] }}</option>

                @endforeach
            </select>
            <input type="hidden" id="task_tag">
            @if($errors->has('tags'))
            <div class="invalid-feedback">
                {{ $errors->first('tags') }}
            </div>
            @endif
            <div class="hidden">
                <input type="checkbox" class="custom-control-input" id="is_inspection" name="is_inspection">
            </div>
            <span class="help-block">{{ trans('cruds.task.fields.tag_helper') }}</span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="due_date">Fecha</label>
            <input class="form-control" type="text" name="due_date" id="due_date" value="{{ old('due_date', $task->due_date) }}" readonly>
            @if($errors->has('due_date'))
            <div class="invalid-feedback">
                {{ $errors->first('due_date') }}
            </div>
            @endif
            <span class="help-block">{{ trans('cruds.task.fields.due_date_helper') }}</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="assigned_to_id">{{ trans('cruds.task.fields.assigned_to') }}</label>
            <select class="form-control select2 {{ $errors->has('assigned_to') ? 'is-invalid' : '' }}" name="assigned_to_id" id="assigned_to_id">
                <option value="">{{ trans('global.pleaseSelect') }}</option>
                @foreach($assigned_tos as $user)
                <option value="{{ $user->id }}" {{ old('assigned_to_id') == $user->id ? 'selected' : '' }}>{{ $user->first_name . ' ' . $user->last_name }}</option>
                @endforeach
            </select>
            @if($errors->has('assigned_to'))
            <div class="invalid-feedback">
                {{ $errors->first('assigned_to') }}
            </div>
            @endif
            <span class="help-block">{{ trans('cruds.task.fields.assigned_to_helper') }}</span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group" id="busines" style="display:none;">
            <label for="busine_id">{{ trans('cruds.task.fields.busine_id') }}</label>
            <select class="form-control select2 {{ $errors->has('busine_id') ? 'is-invalid' : '' }}" name="busine_id" id="busine_id">
                @foreach($bussines as $id => $entry)
                <option value="{{ $id }}" {{ old('busine_id') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                @endforeach
            </select>
            @if($errors->has('busine_id'))
            <div class="invalid-feedback">
                {{ $errors->first('busine_id') }}
            </div>
            @endif
            <span class="help-block">{{ trans('cruds.task.fields.assigned_to_helper') }}</span>
        </div>
    </div>
</div>