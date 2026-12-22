<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    /**
     * Only the portfolio owner may save projects.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-projects') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', Rule::in(Project::CATEGORIES)],
            'project_url' => ['nullable', 'url:http,https', 'max:2048'],
            'technologies' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get the messages shown when a rule fails.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a project title.',
            'description.required' => 'Please describe the project.',
            'category.required' => 'Please choose a category.',
            'category.in' => 'Please choose a category from the list.',
            'project_url.url' => 'Please enter a full link that starts with http:// or https://.',
        ];
    }
}
