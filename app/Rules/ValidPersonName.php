<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPersonName implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $name = trim((string) $value);

        if (mb_strlen($name) < 2) {
            $fail('Nama pemesan minimal terdiri dari 2 karakter.');
            return;
        }

        if (preg_match('/^[0-9]/', $name)) {
            $fail('Nama pemesan tidak boleh diawali dengan angka.');
            return;
        }

        if (! preg_match('/^\p{L}[\p{L}\s.\'\-,]*$/u', $name)) {
            $fail('Nama pemesan hanya boleh berisi huruf, spasi, dan tanda baca nama yang wajar (titik, koma, tanda hubung, apostrof).');
        }
    }
}
