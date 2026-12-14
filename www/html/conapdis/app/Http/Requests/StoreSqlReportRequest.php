<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSqlReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'modulo_id' => 'required|exists:modulos,id',
            'custom_sql' => 'required|string|max:65535',
            'sql_description' => 'nullable|string|max:1000',
            'sql_parameters' => 'nullable|array',
            'sql_parameters.*.name' => 'required_with:sql_parameters|string|max:100',
            'sql_parameters.*.type' => 'required_with:sql_parameters|string|in:text,number,date,boolean',
            'sql_parameters.*.required' => 'nullable|boolean',
            'sql_parameters.*.description' => 'nullable|string|max:255',
            'sql_parameters.*.default_value' => 'nullable|string|max:255',
            'is_sql' => 'required|boolean|in:1',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del reporte es obligatorio.',
            'name.max' => 'El nombre del reporte no puede tener más de 255 caracteres.',
            'modulo_id.required' => 'Debe seleccionar un módulo/gerencia.',
            'modulo_id.exists' => 'El módulo seleccionado no es válido.',
            'custom_sql.required' => 'La consulta SQL es obligatoria.',
            'custom_sql.max' => 'La consulta SQL es demasiado larga.',
            'sql_description.max' => 'La descripción no puede tener más de 1000 caracteres.',
            'sql_parameters.*.name.required_with' => 'El nombre del parámetro es obligatorio.',
            'sql_parameters.*.type.required_with' => 'El tipo del parámetro es obligatorio.',
            'sql_parameters.*.type.in' => 'El tipo de parámetro debe ser: text, number, date o boolean.',
            'is_sql.in' => 'Este formulario es solo para reportes SQL.',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $sql = $this->input('custom_sql');
            
            if ($sql) {
                // Validar que sea una consulta SELECT
                $sqlUpper = strtoupper(trim($sql));
                if (!str_starts_with($sqlUpper, 'SELECT')) {
                    $validator->errors()->add('custom_sql', 'Solo se permiten consultas SELECT.');
                }
                
                // Validar que no contenga comandos peligrosos
                $dangerousKeywords = ['DROP', 'DELETE', 'UPDATE', 'INSERT', 'CREATE', 'ALTER', 'TRUNCATE'];
                foreach ($dangerousKeywords as $keyword) {
                    if (str_contains($sqlUpper, $keyword)) {
                        $validator->errors()->add('custom_sql', 'La consulta SQL contiene comandos no permitidos.');
                        break;
                    }
                }
            }
        });
    }
}
