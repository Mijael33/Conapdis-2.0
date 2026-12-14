<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePcdCvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        // Same rules as store; on update all fields remain optional
        return (new StorePcdCvRequest())->rules();
    }

    public function attributes(): array
    {
        return (new StorePcdCvRequest())->attributes();
    }

    public function messages(): array
    {
        return (new StorePcdCvRequest())->messages();
    }
}
