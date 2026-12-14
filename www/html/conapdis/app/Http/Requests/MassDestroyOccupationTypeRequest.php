<?php

namespace App\Http\Requests;

use App\Models\OccupationType;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyOccupationTypeRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('occupation_type_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:occupation_types,id',
        ];
    }
}
