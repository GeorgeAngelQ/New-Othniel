<?php

namespace App\Http\Requests;

use App\Http\Requests\Products\OnlyId\ProductIdRequest;

final class UpdateProductRequest extends ProductIdRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'required', 'decimal:0,2', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'image_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id_category'],
        ]);
    }
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'name.required' => 'The product name is required.',
            'name.string' => 'The product name must be a string.',
            'name.max' => 'The product name may not be greater than 255 characters.',
            'description.string' => 'The product description must be a string.',
            'price.required' => 'The product price is required.',
            'price.decimal' => 'The product price must be a decimal number with up to 2 decimal places.',
            'price.min' => 'The product price must be at least 0.',
            'stock.required' => 'The product stock is required.',
            'stock.integer' => 'The product stock must be an integer.',
            'stock.min' => 'The product stock must be at least 0.',
            'image_url.url' => 'The product image URL must be a valid URL.',
            'image_url.max' => 'The product image URL may not be greater than 255 characters.',
            'category_id.required' => 'The product category ID is required.',
            'category_id.integer' => 'The product category ID must be an integer.',
            'category_id.exists' => 'The specified product category does not exist.',
        ]);
    }
}
