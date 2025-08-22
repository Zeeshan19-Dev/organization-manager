<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return; // Allow empty/null values
        }

        // Remove all non-digit characters except +
        $cleaned = preg_replace('/[^\d+]/', '', $value);

        // Check if it starts with + (international format)
        if (str_starts_with($cleaned, '+')) {
            // International format: +[country code][number]
            // Must be 7-15 digits total (including country code)
            if (! preg_match('/^\+\d{7,15}$/', $cleaned)) {
                $fail('The :attribute must be a valid international phone number (e.g., +1234567890).');

                return;
            }
        } else {
            // Local format: just digits
            // Must be 7-15 digits
            if (! preg_match('/^\d{7,15}$/', $cleaned)) {
                $fail('The :attribute must be a valid phone number with 7-15 digits.');

                return;
            }
        }
    }
}
