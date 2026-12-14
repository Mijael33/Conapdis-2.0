<?php

namespace App\Http\Requests;

use App\Models\OrderingBallot;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyOrderingBallotRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('ordering_ballot_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:ordering_ballots,id',
        ];
    }
}
