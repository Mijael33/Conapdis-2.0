<?php

namespace App\Http\Requests;

use App\Models\Busine;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyBusineRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('busine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:busines,id',
        ];
    }
}
