<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'min:2', 'max:120'],
            'sender_email' => ['required', 'string', 'email:rfc', 'max:160'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            // Honeypot spam protection field: bots filling this field are rejected
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.max' => 'Spam detection triggered.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sender_name' => strip_tags(trim((string) $this->input('sender_name'))),
            'sender_email' => trim((string) $this->input('sender_email')),
            'subject' => strip_tags(trim((string) $this->input('subject'))),
            'message' => strip_tags(trim((string) $this->input('message'))),
        ]);
    }
}
