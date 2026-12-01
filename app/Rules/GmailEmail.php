<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GmailEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $email = strtolower(trim((string) $value));

        if (! preg_match('/^[a-z0-9._%+-]+@gmail\.com$/', $email)) {
            $fail('Email wajib menggunakan domain @gmail.com yang valid (contoh: pengelola@gmail.com).');
        }
    }
}
