<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssuePolicyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'insurance_provider' => 'required|in:walaa,medgulf,takaful_alrajhi',
            'personal_details' => 'required|array',
            'personal_details.name' => 'required|string|max:255|regex:/^[^\\x{0600}-\\x{06FF}]+$/u',
            'personal_details.name_ar' => 'required|string|max:255',
            'personal_details.gender' => 'required|in:M,F',
            'personal_details.email' => 'required|email|max:255',
            'personal_details.phone_number' => ['required', 'regex:/^\+\d{10,15}$/'],
            'personal_details.birthdate' => 'required|date|before:today',
            'personal_details.nationality' => 'required|string|size:2',
            'personal_details.nationality_id' => 'required|string|max:20',

            'building_details' => 'required|array',
            'building_details.building_age' => 'required|integer|min:0',
            'building_details.building_type' => 'required|in:apartment,villa,private_accommodation',
            'building_details.apartment_size' => 'required|integer|min:0',

            'address' => 'required|array',
            'address.street_name' => 'required|string|max:255',
            'address.building_number' => 'required|string|max:50',
            'address.district_name' => 'required|string|max:255',
            'address.city_name' => 'required|string',
            'address.additional_number' => 'required|string|max:20',
            'address.zip_code' => 'required|string|max:20',
            'address.unit_number' => 'required|string|max:20',

            'property_cost' => 'nullable|required_without:contents_cost|numeric|min:1',
            'contents_cost' => 'nullable|required_without:property_cost|numeric|min:1',

            'iban' => ['required', 'regex:/^SA[0-9A-Z]{22}$/'],

            'start_date' => 'required|date|after:today',

            'has_agreed_to_terms_and_conditions' => 'accepted',

            'redirect_url' => 'required|url',
        ];
    }
}
