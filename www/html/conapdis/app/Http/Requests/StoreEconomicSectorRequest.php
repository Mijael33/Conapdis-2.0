<?php

namespace App\Http\Requests;

use App\Models\EconomicSector;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreEconomicSectorRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('economic_sector_create');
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
