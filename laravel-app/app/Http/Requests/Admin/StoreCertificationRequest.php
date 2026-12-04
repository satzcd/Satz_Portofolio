<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCertificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'issuer' => ['nullable', 'string', 'max:160'],
            'credential_summary' => ['nullable', 'string', 'max:220'],
            'issued_at' => ['nullable', 'date'],
            'credential_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
