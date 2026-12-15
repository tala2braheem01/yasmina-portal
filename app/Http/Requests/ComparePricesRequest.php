<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComparePricesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_cost' => 'nullable|required_without:contents_cost|numeric|min:1',
            'contents_cost' => 'nullable|required_without:property_cost|numeric|min:1',
        ];
    }
}