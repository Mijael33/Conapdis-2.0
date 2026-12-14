<?php

namespace App\Http\Requests;

use App\Models\CertificateAbi;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreCertificateAbiRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('certificate_abi_create');
    }

    public function rules()
    {
        return [
            'date_certificate' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'due_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'number_certificate' => [
                'string',
                'nullable',
            ],
        ];
    }
}
