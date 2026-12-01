<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPersonName implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Nama harus berupa teks yang valid.');
            return;
        }

        $name = trim($value);

        if (mb_strlen($name) < 2) {
            $fail('Nama minimal terdiri dari 2 karakter.');
            return;
        }

        // Tolak jika diawali angka atau karakter non-huruf
        if (preg_match('/^[\d]/u', $name)) {
            $fail('Nama pemesan tidak boleh diawali angka.');
            return;
        }

        if (! preg_match('/^\p{L}[\p{L}\s.\'\-,]*$/u', $name)) {
            $fail('Nama pemesan hanya boleh berisi huruf asli, spasi, dan tanda baca nama yang wajar (titik, koma, tanda hubung, apostrof).');
        }
    }
}
