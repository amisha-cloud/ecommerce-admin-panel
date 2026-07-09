<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'category_id' => 'required|exists:categories,id',
        'brand_id'    => 'required|exists:brands,id',
        'name'        => 'required|string|max:255',
        'slug'        => 'required|string|unique:products,slug',
        'price'       => 'required|numeric|min:0',
        'quantity'    => 'required|integer|min:0',
        'description' => 'nullable|string',
        'image'       => 'nullable|string',
        'status'      => 'required|boolean',
    ];
}
}