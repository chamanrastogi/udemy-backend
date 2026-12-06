<?php

namespace App\Http\Requests\Backend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogPostRequest extends FormRequest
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
            'blogcat_id' => ['required', 'integer', Rule::exists('blog_categories', 'id')],
            'post_title' => ['nullable', 'string', 'max:255'],
            'post_slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blog_posts', 'post_slug')->ignore($this->route('blog_post')),
            ],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'long_descp' => ['nullable', 'string'],
        ];
    }
}
