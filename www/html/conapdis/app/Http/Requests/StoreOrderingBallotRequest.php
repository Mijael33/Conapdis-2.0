<?php

namespace App\Http\Requests;

use App\Models\OrderingBallot;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreOrderingBallotRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('ordering_ballot_create');
    }

    public function rules()
    {
        return [
            'num_boleta' => [
                'string',
                'nullable',
            ],
            'hour' => [
                'date_format:' . config('panel.time_format'),
                'nullable',
            ],
            'date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
