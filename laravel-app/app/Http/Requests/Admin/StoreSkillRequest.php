<?php

namespace App\Http\Requests\Admin;

use App\Models\Skill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $skill = $this->route('skill');
        $allowedCategories = array_merge(array_keys(Skill::STACK_CATEGORIES), [Skill::CAPABILITY_CATEGORY]);

        return [
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', Rule::in($allowedCategories)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'proficiency' => ['nullable', 'integer', 'min:1', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('skills', 'slug')->ignore($skill?->id),
            ],
        ];
    }
}
