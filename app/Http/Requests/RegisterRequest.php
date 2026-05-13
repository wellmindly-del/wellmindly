<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'first_name'     => 'required|string|max:100',
            'middle_name'    => 'nullable|max:100',
            'nick_name'    => 'nullable|max:100',
            'last_name'      => 'required|string|max:100',
            'profile_photo'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gender'         => 'required|in:male,female,other,prefer_not_to_say',
            'dob'            => 'required|date',
            'email'          => 'required|email',
            'billing_email'          => 'required|email',
            'phone_number'   => 'required|string|max:20',
            'phone'   => 'nullable|string|max:20',
            'websitelink'    => 'required|url',

            'city'           => 'nullable|string',
            // 'billing_city'           => 'required|string',
            'full_name'           => 'required|string',
            'state'          => 'required|string',
            'billing_state'          => 'required|string',
            'country'        => 'required|string',
            'billing_country'        => 'required|string',
            'online_method'  => 'required|in:Yes,No',

            'specialization' => 'required|string',
            'qualification'  => 'required|string',
            'reg_no'         => 'required|string|max:50',
            'experience'     => 'required|integer|min:0',

            'language'       => 'required|array|min:1',
            'language.*'     => 'required|string',

            'mode_session'   => 'required',
            'session_duration' => 'required|string',
            'availabilities' => 'nullable|array',
            'availabilities.*.start_time' => 'nullable',
            'availabilities.*.end_time'   => 'nullable',
            'availabilities.*.is_available' => 'nullable|in:0,1',
            'fee'            => 'required|numeric|min:0',
			'currency'    =>   'nullable|string',
            'free_session'   => 'required|in:yes,no',

            'bio'            => 'required|string',
            'address_line1'        => 'required|string',
            'address_line2'        => 'nullable|string',
			'postal_code'      => 'nullable|numeric',
			
            'therapy_style'  => 'required|string',
            'achievements'   => 'nullable|string',

            'certificates.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'linkedin'       => 'required|url',
            'instagram'      => 'required|url',
            'facebook'       => 'required|url',
            'editid'         => 'nullable|integer',
            'password'       => 'nullable|string|confirmed',
            'password_confirmation' => 'nullable|string',
        ];
    }

      public function messages()
        {
            return [
                'first_name.required' => 'First name is required.',
                'email.email'         => 'Please provide a valid email address.',
                'profile_photo.image' => 'Profile photo must be a valid image (jpg/png).',
                'certificates.*.mimes' => 'Certificates must be PDF or JPG/PNG format.',
            ];
        }
}
