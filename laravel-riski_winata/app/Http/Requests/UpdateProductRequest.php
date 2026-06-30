<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'name' => 'required|max:255',

            'description' => 'nullable',

            'price' => 'required|numeric|min:1',

            'stock' => 'required|integer|min:0',

            'category' => 'required|max:100',

        ];
    }
}
