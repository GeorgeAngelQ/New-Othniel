<?php

namespace App\Http\Requests\Products\OnlyId;

use App\Http\Requests\Base\BaseRequest;

class ProductIdRequest extends BaseRequest
{
    public function prepareForValidation(): void
    {
        $this->merge([
            'id_product' => $this->route('id_product'),
        ]);
    }

    public function rules(): array
    {
        return [
            'id_product' => ['required', 'integer', 'min:0', 'exists:products,id_product'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_product.required' => 'The product ID is required.',
            'id_product.integer' => 'The product ID must be an integer.',
            'id_product.min' => 'The product ID must be a positive integer.',
            'id_product.exists' => 'The specified product does not exist.',
        ];
    }
}
