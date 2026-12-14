<?php

namespace App\Http\Requests;

use App\Models\Expedient;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyExpedientRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('expedient_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:expedients,id',
        ];
    }
}
