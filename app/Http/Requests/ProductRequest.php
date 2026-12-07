<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        // On edit, {product} exists in the route; ignore its own SKU for the unique check
        $productId = $this->route('product')?->id;

        return [
            'name'          => ['required', 'string', 'max:255'],
            'sku'           => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($productId)],
            'category_id'   => ['nullable', 'exists:categories,id'],
            'price'         => ['required', 'numeric', 'min:0'],
            'cost'          => ['nullable', 'numeric', 'min:0'],
            'description'   => ['nullable', 'string', 'max:1000'],
            'image'         => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'], // 2 MB
            'stock'         => ['nullable', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['sometimes', 'boolean'],
        ];
    }
}