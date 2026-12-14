<?php

namespace App\Http\Requests;

use App\Models\EconomicSector;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateEconomicSectorRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('economic_sector_edit');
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
