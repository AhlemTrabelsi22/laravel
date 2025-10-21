<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() || $this->isMethod('GET');
    }

    protected function prepareForValidation(): void
    {
        // Set condition to 'poor' for repair type BEFORE validation
        if ($this->input('type') === 'repair') {
            $this->merge([
                'condition' => 'poor'
            ]);
        }
    }

    public function rules(): array
    {
        $id = $this->route('listing')?->id;

        return [
            'title'       => ['required','string','min:5','max:80'],
            'description' => ['required','string','min:20','max:2000'],
            'type'        => ['required', Rule::in(['sell','free','repair'])],
            'condition'   => ['required', Rule::in(['like_new','good','poor'])],
            'category_id' => ['required','exists:categories,id'],
            'price'       => [Rule::requiredIf($this->input('type') === 'sell'), 'nullable', 'numeric', 'min:0'],
            'city'         => ['required', 'string', 'min:2', 'max:60'],
            'status'       => ['required', Rule::enum(ListingStatus::class)],
            'cover_image'  => ['nullable', 'image', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for your listing.',
            'title.min' => 'The title must be at least 5 characters.',
            'title.max' => 'The title cannot exceed 80 characters.',
            'description.required' => 'Please provide a description.',
            'description.min' => 'The description must be at least 20 characters.',
            'description.max' => 'The description cannot exceed 2000 characters.',
            'type.required' => 'Please select a listing type.',
            'type.in' => 'Invalid listing type selected.',
            'condition.required' => 'Please select the item condition.',
            'condition.in' => 'Invalid condition selected.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category does not exist.',
            'price.required_if' => 'Price is required for items listed for sale.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',
            'city.required' => 'Please enter your city.',
            'city.min' => 'City name must be at least 2 characters.',
            'city.max' => 'City name cannot exceed 60 characters.',
            'cover_image.image' => 'The file must be an image.',
            'cover_image.max'   => 'The image size cannot exceed 10MB.',
        ];
    }

    protected function passedValidation(): void
    {
        // Normalize data based on type
        if ($this->input('type') === 'repair') {
            // For repair listings: no price, set condition to 'poor' automatically
            $this->merge([
                'price' => null,
                'condition' => 'poor'
            ]);
        } elseif ($this->input('type') === 'free') {
            // For free listings: no price, but allow condition to be set
            $this->merge([
                'price' => null,
            ]);
        }

        // Normalize city (capitalize first letter of each word)
        if ($this->has('city')) {
            $this->merge([
                'city' => ucwords(strtolower(trim($this->input('city'))))
            ]);
        }
    }
}
