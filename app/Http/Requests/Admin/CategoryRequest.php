<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // You can tighten this if you add auth/roles later
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'parent_id' => $this->input('parent_id') ?: null,
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('category')?->id;

        return [
            'name'      => [
                'required','string','min:2','max:60',
                Rule::unique('categories','name')->ignore($id),
            ],
            'parent_id' => [
                'nullable','integer','exists:categories,id',
                Rule::notIn([$id]), // cannot be its own parent
            ],
            'is_active' => ['sometimes','boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.not_in' => 'A category cannot be its own parent.',
        ];
    }
}
