<?php

namespace App\Http\Requests\Backend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutPageRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'phone' => ['nullable', 'string', 'max:255'],
            'setup_growth' => ['nullable', 'string', 'max:255'],
            'problem_solving' => ['nullable', 'string', 'max:255'],
            'passive_income' => ['nullable', 'string', 'max:255'],
            'goal_achiever' => ['nullable', 'string', 'max:255'],
        ];
    }
}
