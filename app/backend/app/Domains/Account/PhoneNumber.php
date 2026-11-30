<?php

namespace App\Domains\Account;

class PhoneNumber
{
    public const PATTERN = '/^\+[1-9][0-9]{7,14}$/D';

    public static function normalize(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $phone = preg_replace('/[\s().-]+/u', '', $value) ?? '';

        return match (true) {
            preg_match('/^0[0-9]{9}$/D', $phone) === 1 => '+38'.$phone,
            preg_match('/^380[0-9]{9}$/D', $phone) === 1 => '+'.$phone,
            default => $phone,
        };
    }
}
