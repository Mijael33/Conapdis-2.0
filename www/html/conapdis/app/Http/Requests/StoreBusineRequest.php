<?php

namespace App\Http\Requests;

use App\Models\Busine;
use Gate;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class StoreBusineRequest extends FormRequest
{
    public function authorize()
    {
        return true;//Gate::allows('busine_create');
    }

    public function rules()
    {
        return [
            'company_name' => [
                'string',
                'nullable',
            ],
            'type_rif' => [
                'required',
            ],
            'rif' => [
                'required',
                'string',
                Rule::unique('empresas', 'rif')->whereNull('deleted_at'),
            ],
            'code_branch_office' => [
                'nullable',
                'string',
     
            ],
            'comercial_designation' => [
                'string',
                'nullable',
            ],
            'location' => [
                'string',
                'nullable',
            ],
            'registration_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'duration' => [
                'string',
                'nullable',
            ],
            'representative_legal' => [
                'string',
                'nullable',
            ],
            'email_r' => [
                'required_without:email_rl',
                'nullable',
                'email',
                'max:255',
            ],
            'email_rl' => [
                'required_without:email_r',
                'nullable',
                'email',
                'max:255',
            ],
            'first_name_rl' => [
                'string',
                'nullable',
            ],
            'last_name_rl' => [
                'string',
                'nullable',
            ],
            'identity_card_rl' => [
                'required',
                'string',
         
            ],
            'position' => [
                'string',
                'nullable',
            ],
/*             'tomo' => [
                'nullable',
                'integer',
                
            ],
            'folio' => [
                'nullable',
                'integer',
    
            ], */
            'number' => [
                'nullable',
                'string',
                'max:50',
            ],
            'employer_number_ivss' => [
                'nullable',
                'string',
         
            ],
            'web' => [
                'string',
                'nullable',
            ],
            'phone' => [
                'nullable',
                'string',
            ],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        Log::warning('Busine validation failed', [
            'path' => $this->path(),
            'user_id' => optional($this->user())->id,
            'errors' => $validator->errors()->toArray(),
        ]);

        parent::failedValidation($validator);
    }
}
