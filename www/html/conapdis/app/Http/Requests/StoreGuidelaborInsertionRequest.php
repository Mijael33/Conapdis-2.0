<?php

namespace App\Http\Requests;

use App\Models\GuidelaborInsertion;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreGuidelaborInsertionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guidelabor_insertion_create');
    }

    public function rules()
    {
        return [
            'ejecutivos' => [
                'string',
                'nullable',
            ],
            'empleados' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'obreros' => [
                'string',
                'nullable',
            ],
            'total_nomina' => [
                'string',
                'nullable',
            ],
            'supera_num_119' => [
                'string',
                'nullable',
            ],
        ];
    }
}
