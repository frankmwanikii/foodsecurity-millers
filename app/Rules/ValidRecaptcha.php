<?php

namespace App\Rules;

use App\Support\Recaptcha;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidRecaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $token = is_string($value) ? $value : null;

        if (! Recaptcha::verify($token, request()->ip(), request()->getHost())) {
            $fail('Please complete the security check.');
        }
    }
}
