<?php

namespace App\Http\Requests;

use App\Models\EconomicActivy;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyEconomicActivyRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('economic_activy_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:economic_activies,id',
        ];
    }
}
