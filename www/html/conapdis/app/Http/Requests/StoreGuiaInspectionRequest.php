<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuiaInspectionRequest extends FormRequest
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
            'num_guia'=> [
                'required',
            ],
            'inspection_unit_id' => [
                'required',
            ],
            'inspection_request_id' => [
                'required',
            ],
            'busine_id' => [
                'required',
            ],
            'user_id' => [
                'required',
     
            ],
            'name_admin_designe' => [
                'required',
            ],
            'last_name_admin_designe' => [
                'required',
            ],
            'identity_card_admin' => [
                'required',
            ],
            'position_id' => [
                'required',
            ],
            'phone_admin' => [
                'required',
            ],
            'email_admin' => [
                'required',
            ],
            'occupation_type_id' => [
               'required',
            ],
            'expedient_id' => [
                'required',
            ],

            'ejecutivos' => [
                'required',
         
            ],
            'empleados' => [
                'required',
            ],
            'obreros' => [
                'required',
                
            ],
            'total_nomina' => [
                'required',
    
            ],
            'guide_inspection_id' => [
                'required',
        
            ],
            'de_20_a_39' => [
                'required',
         
            ],
            'de_40_a_59' => [
                'required',
            ],
            'de_60_a_79' => [
                'required',
            ],
            'de_80_a_99' => [
                'required',
            ],
            'de_100_a_119' => [
                'required',
            ],
            'supera_num_119' => [
                'required',
            ],
        ];
    }
}
