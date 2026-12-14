<?php

namespace App\Http\Requests;

use App\Models\CertificateAbi;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyCertificateAbiRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('certificate_abi_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:certificate_abis,id',
        ];
    }
}
