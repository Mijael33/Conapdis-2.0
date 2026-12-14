<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisualReportRequest extends FormRequest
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
            'main_table' => 'required|string|max:255',
            'selected_columns' => 'required|string',
            'selected_joins' => 'nullable|string',
            'default_filters' => 'nullable|string',
            'default_sort_by' => 'nullable|string',
            'is_sql' => 'required|boolean|in:0',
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
            'main_table.required' => 'Debe seleccionar una tabla principal.',
            'selected_columns.required' => 'Debe seleccionar al menos un campo para el reporte.',
            'is_sql.in' => 'Este formulario es solo para reportes visuales.',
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
            // Validar que selected_columns sea un JSON válido y contenga al menos un elemento
            $selectedColumns = $this->input('selected_columns');
            if ($selectedColumns) {
                $columns = json_decode($selectedColumns, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $validator->errors()->add('selected_columns', 'El formato de campos seleccionados no es válido.');
                } elseif (empty($columns)) {
                    $validator->errors()->add('selected_columns', 'Debe seleccionar al menos un campo para el reporte.');
                }
            }
        });
    }
}
