<?php

namespace App\Http\Requests;

use App\Models\EconomicSector;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyEconomicSectorRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('economic_sector_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:economic_sectors,id',
        ];
    }
}
