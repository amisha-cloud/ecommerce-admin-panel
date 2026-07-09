<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Allow this request?
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            'category_id' => 'required|exists:categories,id',

            'brand_id' => 'required|exists:brands,id',

            'name' => 'required|string|max:255',

            'slug' => [
                'required',
                Rule::unique('products', 'slug')->ignore($this->route('id')),
            ],

            'price' => 'required|numeric|min:0',

            'quantity' => 'required|integer|min:0',

            'description' => 'nullable|string',

            'image' => 'nullable|string',

            'status' => 'required|boolean',
        ];
    }
}