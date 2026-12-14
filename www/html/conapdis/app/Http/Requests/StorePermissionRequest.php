<?php

namespace App\Http\Requests;

use App\Models\Permission;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class StorePermissionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('permission_create');
    }

    public function rules()
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_]+$/',
                // Único entre registros no eliminados (SoftDeletes)
                Rule::unique('permissions', 'title')->whereNull('deleted_at'),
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
