<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) && ! is_numeric($value)) {
            $fail('Nomor telepon tidak valid.');
            return;
        }

        $phone = trim((string) $value);

        // Wajib 12-13 digit angka dengan awalan nomor seluler Indonesia yang wajar
        if (! preg_match('/^(08[1-9][0-9]{9,10}|628[1-9][0-9]{8,9})$/', $phone)) {
            $fail('Nomor telepon harus berupa 12-13 digit angka yang valid (contoh: 081234567890).');
            return;
        }

        // Tolak jika seluruh angka sama persis (contoh: 1111111111111)
        if (preg_match('/^(\d)\1+$/', $phone)) {
            $fail('Nomor telepon tidak boleh hanya berisi angka berulang.');
            return;
        }

        // Tolak jika kombinasi angka tidak wajar (< 4 digit unik atau 6+ angka sama berurutan)
        if (count(array_unique(str_split($phone))) < 4 || preg_match('/(\d)\1{5,}/', $phone)) {
            $fail('Nomor telepon tidak boleh menggunakan kombinasi angka berulang yang tidak wajar.');
            return;
        }

        // Tolak deret angka berurutan murni
        $asc = '01234567890123456789';
        $desc = '98765432109876543210';
        if (str_contains($asc, $phone) || str_contains($desc, $phone)) {
            $fail('Nomor telepon tidak boleh berupa deret angka berurutan.');
        }
    }
}
