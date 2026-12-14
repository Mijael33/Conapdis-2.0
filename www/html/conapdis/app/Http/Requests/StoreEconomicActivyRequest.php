<?php

namespace App\Http\Requests;

use App\Models\EconomicActivy;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreEconomicActivyRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('economic_activy_create');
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
