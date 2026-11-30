<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class PasswordResetLinkRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge(['email' => Str::lower($email)]);
        }
    }

    public function rules(): array
    {
        return ['email' => ['bail', 'required', 'email', 'max:255']];
    }

    public function messages(): array
    {
        return [
            'email.required' => __('account.email.required'),
            'email.email' => __('account.email.invalid'),
            'email.max' => __('account.email.max'),
        ];
    }
}
