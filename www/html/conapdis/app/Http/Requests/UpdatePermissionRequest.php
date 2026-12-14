<?php

namespace App\Http\Requests;

use App\Models\Permission;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('permission_edit');
    }

    public function rules()
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('permissions', 'title')->whereNull('deleted_at')->ignore($this->route('permission')?->id ?? null),
            ],
            'name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'guard_name' => [
                'nullable',
                Rule::in(['web']),
            ],
        ];
    }
}
