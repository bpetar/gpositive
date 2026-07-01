<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $imageRule = $this->isMethod('post')
            ? ['nullable', 'image', 'max:5120']
            : ['nullable', 'image', 'max:5120'];

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['text', 'program'])],
            'body' => ['required', 'string'],
            'price' => ['nullable', 'string', 'max:255'],
            'video' => ['nullable', 'string', 'max:255'],
            'image' => $imageRule,
        ];
    }
}
