<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'initials' => ['required', 'string', 'max:10'],
            'headline' => ['required', 'string', 'max:255'],
            'role_tags' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:2000'],
            'education_summary' => ['nullable', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:160'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'is_available_for_roles' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
        ];
    }
}
