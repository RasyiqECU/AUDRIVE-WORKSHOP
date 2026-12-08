<?php

declare(strict_types=1);

namespace App\Rules;

use App\Support\Contact;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! Contact::isValidPhone($value)) {
            $fail('Nomor HP tidak valid. Contoh: 081234567890 atau +6281234567890.');
        }
    }
}
