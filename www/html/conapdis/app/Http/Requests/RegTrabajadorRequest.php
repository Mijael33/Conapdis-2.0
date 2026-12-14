<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegTrabajadorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'ha_informado_conapdis'         => 'required',
            'ultimo_periodo_inf'            => 'required_if:ha_informado_conapdis,si',
            'constancia_primer_sem'         => 'required_if:ha_informado_conapdis,si',
            'date_primer_sem'               => 'required_if:ha_informado_conapdis,si',
            'constancia_segundo_sem'        => 'required_if:ha_informado_conapdis,si',
            'date_segundo_sem'              => 'required_if:ha_informado_conapdis,si',
        ];
    }
}
