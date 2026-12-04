<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreEducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'degree' => ['required', 'string', 'max:160'],
            'institution' => ['required', 'string', 'max:180'],
            'field_of_study' => ['nullable', 'string', 'max:160'],
            'start_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'end_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
