<?php

namespace App\Http\Requests;

use App\Models\InspeccionUnit;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyInspeccionUnitRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('inspeccion_unit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:inspeccion_units,id',
        ];
    }
}
