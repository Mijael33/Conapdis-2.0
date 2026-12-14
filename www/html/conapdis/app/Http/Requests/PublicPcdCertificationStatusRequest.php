<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PublicPcdCertificationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cedula = $this->input('cedula');
        if (is_string($cedula) || is_numeric($cedula)) {
            // Solo dígitos; el backend limpia aunque el front no filtre.
            $digits = preg_replace('/\D+/', '', (string) $cedula);
            $this->merge(['cedula' => $digits]);
        }

        $tipo = $this->input('tipo_cedula');
        if (is_string($tipo)) {
            $this->merge(['tipo_cedula' => strtoupper(trim($tipo))]);
        }
    }

    public function rules(): array
    {
        $rules = [
            // Honeypot: debe venir vacío o ausente. Bots suelen llenarlo.
            'website' => ['nullable', 'string', 'max:0'],
            'cedula' => ['required', 'string', 'regex:/^[0-9]{6,10}$/'],
            'tipo_cedula' => ['nullable', 'string', 'in:V,E,P,J'],
            'captcha_token' => [
                config('public_pcd_verify.captcha_required') && config('public_pcd_verify.captcha_driver') !== 'disabled'
                    ? 'required'
                    : 'nullable',
                'string',
                'max:4000',
            ],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'cedula.required' => 'cedula_requerida',
            'cedula.regex' => 'cedula_invalida',
            'tipo_cedula.in' => 'tipo_cedula_invalido',
            'captcha_token.required' => 'captcha_requerido',
            'website.max' => 'solicitud_invalida',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        // Misma forma de respuesta: no filtrar detalles útiles a atacantes.
        throw new HttpResponseException(response()->json([
            'certificado' => false,
            'error' => 'solicitud_invalida',
        ], 422));
    }
}
