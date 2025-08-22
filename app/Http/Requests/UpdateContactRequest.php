<?php

namespace App\Http\Requests;

use App\Models\Contact;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:'.Contact::MAX_FIRST_NAME_LENGTH,
            'last_name' => 'required|string|max:'.Contact::MAX_LAST_NAME_LENGTH,
            'email' => [
                'nullable',
                'max:'.Contact::MAX_EMAIL_LENGTH,
            ],
            'phone' => [
                'nullable',
                'string',
                'max:'.Contact::MAX_PHONE_LENGTH,
                new PhoneNumber,
            ],
            'avatar' => 'nullable|image|mimes:'.implode(',', Contact::AVATAR_ALLOWED_MIMES).'|max:'.Contact::AVATAR_MAX_SIZE_KB,
            'remove_avatar' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'email.email' => 'Please enter a valid email address.',
            'email.regex' => 'Please enter a valid email address format.',
            'phone.regex' => 'Please enter a valid phone number (e.g., +1234567890 or 1234567890).',
        ];
    }
}
