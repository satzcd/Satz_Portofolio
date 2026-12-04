<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $project = $this->route('project');
        $thumbnailMime = $this->file('thumbnail')?->getMimeType();

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'nullable',
                'string',
                'max:180',
                Rule::unique('projects', 'slug')->ignore($project?->id),
            ],
            'kicker' => ['nullable', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:1500'],
            'description' => ['nullable', 'string', 'max:5000'],
            'highlights_text' => ['nullable', 'string', 'max:2000'],
            'architecture_flow' => ['nullable', 'string', 'max:500'],
            'mockup_type' => ['nullable', 'in:ecommerce,movie'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'live_demo_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'thumbnail' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,webm',
                'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm',
                Rule::when(
                    in_array($thumbnailMime, ['video/mp4', 'video/webm'], true),
                    ['max:20480'],
                    ['max:4096']
                ),
            ],
            'gallery' => ['nullable', 'array', 'max:6'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
