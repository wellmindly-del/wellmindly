<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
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
          
            'full_name'             => 'required|string|max:255',
            'nick_name'             => 'nullable|string|max:255',
            'profile_photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'certificates'          => 'nullable',
            'gender'                => 'required|in:male,female,other,prefer_not_to_say',
            'dob'                   => 'required|date|before:today',

            'phone_number'          => 'required|string|max:20',
            'email'                 => 'required|string',
            'preferred_contact'     => 'nullable|string|max:255',

            'city'                  => 'nullable|string|max:255',
            'state'                 => 'required|string|max:255',
            'country'               => 'required|string|max:255',
            'online_method'         => 'nullable|in:Yes,No',

            'looking_for'           => 'nullable|string|max:255',
            'concerns'              => 'required|array',
            'therapist_gender'      => 'nullable|string|max:50',
            'therapist_lang'        => 'nullable|array',
            'preferred_session_mode'=> 'nullable|string|max:50',
            'budget'                => 'nullable|integer|min:0',

            'preferred_days'        => 'nullable|array',
            'time_slot'             => 'nullable|string|max:100',

            'current_medications'   => 'nullable|string',
            'university_id'   => 'nullable|string',
            'is_student'   => 'nullable|integer',
            'prev_therapy_details'  => 'nullable|string',
            'prev_therapy_experience'=> 'nullable|string',

            'emergency_name'        => 'nullable|string|max:255',
            'emergency_phone'       => 'nullable|string|max:20',
            'emergency_relation'    => 'nullable|string|max:100',

            'notifications'         => 'nullable|array',
            'editid'         => 'nullable|integer',

            'username'              => 'required|string',
            'password'              => 'nullable|string|confirmed',
            'password_confirmation' => 'nullable|string',
            'frontendForm'          => 'nullable',

        ];
      
    }

      public function messages(): array
        {
            return [
                'full_name.required'        => 'Full name is required.',
                'gender.required'           => 'Please select your gender.',
                'dob.required'              => 'Date of birth is required.',
                'dob.before'                => 'Date of birth must be before today.',
                'concerns.required'         => 'Please select Concerns / Issues .',

                'user_id.required'          => 'User ID is required.',
                'user_id.exists'            => 'The selected user does not exist.',
                'user_id.uuid'              => 'Invalid user identifier.',

                'city.required'             => 'City is required.',
                'state.required'            => 'State is required.',
                'country.required'          => 'Country is required.',
                'online_method.required'    => 'Please specify if online method is available.',

                'budget.integer'            => 'Budget must be a valid number.',
                'budget.min'                => 'Budget must be at least 0.',

                'profile_photo.image'       => 'Profile photo must be an image.',
                'profile_photo.mimes'       => 'Profile photo must be JPG, JPEG, or PNG.',
                'profile_photo.max'         => 'Profile photo cannot exceed 2MB.',

                'notifications.array'       => 'Notifications must be a valid JSON array.',
            ];
        }

}
