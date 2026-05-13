<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_name' => 'required|string|max:255',
            'service_details' => 'required|string',
            'service_area' => 'required|string|max:255',
            'service_duration' => 'required|string|max:255',
            'what_brings_you_to_therapy' => 'required|string',
            'status' => 'nullable|string|max:255',
            'service_area_id' => 'nullable|integer',
            // 'price_india' => 'nullable|numeric',
            // 'price_outside_india' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'currency' => 'nullable',
            'service_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:16384',

        ];
    }
}
