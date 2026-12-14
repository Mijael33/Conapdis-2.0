<?php

namespace App\Http\Requests;

use Gate;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Http\Response;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserBussinesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => [
                'string',
                'nullable',
            ],
            'last_name' => [
                'string',
                'nullable',
            ],
            /* 'type_rif' => [
                'nullable',
                'in:' . implode(',', Arr::pluck(User::TYPE_RIF_SELECT, 'value')),
            ],
             */
            /* 'rif' => [
                'string',
                'nullable',
            ], */
            'type_identity_card' => [
                'nullable',
                'in:' . implode(',', Arr::pluck(User::TYPE_IDENTITY_CARD_SELECT, 'value')),
            ],
            'number_document_identity' => [
                'required',
                'string',
                'nullable',
            ],
            'username' => [
                'string',
                'min:3',
                'max:20',
                'nullable',
            ],
            'email' => [
                'required',
                'unique:users',
            ],
            'password' => [
                'required',
            ],
            'roles' => [
                'required',
                //'array',
            ],
            'country_id' => [
                'integer',
                'exists:countries,id',
                'nullable',
            ],
            'state_id' => [
                'integer',
                'exists:states,id',
                'nullable',
            ],
            'municipality_id' => [
                'integer',
                'exists:municipalities,id',
                'nullable',
            ],
            'parishe_id' => [
                'integer',
                'exists:parishes,id',
                'nullable',
            ],
            'position_id' => [
                'integer',
                'exists:positions,id',
                'nullable',
            ],
        ];
    }
}
