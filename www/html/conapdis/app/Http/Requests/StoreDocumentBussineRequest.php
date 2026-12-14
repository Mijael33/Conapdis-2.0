<?php

namespace App\Http\Requests;

use App\Models\DocumentBussine;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreDocumentBussineRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('document_bussine_create');
    }

    public function rules()
    {
        return [
            'registration_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
