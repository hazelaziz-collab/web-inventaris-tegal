<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidUsername implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $username = (string) $value;

        if (mb_strlen($username) < 8) {
            $fail('Username minimal 8 karakter.');

            return;
        }

        if (preg_match('/^[A-Za-z0-9._-]+$/', $username) !== 1) {
            $fail('Username hanya boleh berisi huruf, angka, titik, garis bawah, dan tanda hubung.');

            return;
        }

        if (preg_match_all('/\d/', $username) < 2) {
            $fail('Username harus mengandung minimal 2 angka.');
        }
    }
}
