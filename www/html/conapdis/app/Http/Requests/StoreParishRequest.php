<?php

namespace App\Http\Requests;

use App\Models\Parish;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreParishRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('parish_create');
    }

    public function rules()
    {
        return [
            'nombre' => [
                'string',
                'nullable',
            ],
        ];
    }
}
