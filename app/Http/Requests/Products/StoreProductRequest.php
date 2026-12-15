<?php

namespace App\Http\Requests\Products;

use App\Http\Requests\Base\BaseRequest;

final class StoreProductRequest extends BaseRequest
{

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'decimal:2', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'id_category' => ['required', 'integer', 'exists:categories,id_category'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'name.string' => 'Product name must be a string.',
            'name.max' => 'Product name may not be greater than 255 characters.',
            'description.max' => 'Description may not be greater than 255 characters.',
            'description.string' => 'Description must be a string.',
            'price.required' => 'Price is required.',
            'price.decimal' => 'Price must be a decimal number with 2 decimal places.',
            'price.min' => 'Price must be at least 0.',
            'stock.required' => 'Stock is required.',
            'stock.integer' => 'Stock must be an integer.',
            'stock.min' => 'Stock must be at least 0.',
            'image_url.url' => 'Image URL must be a valid URL.',
            'image_url.max' => 'Image URL may not be greater than 255 characters.',
            'id_category.required' => 'Category ID is required.',
            'id_category.integer' => 'Category ID must be an integer.',
            'id_category.exists' => 'Category ID must exist in the categories table.',
        ];
    }
}
