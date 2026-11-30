<?php

namespace App\Http\Requests\Account;

class ResetPasswordRequest extends PasswordResetLinkRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'token' => ['required', 'string', 'size:64'],
            'password' => ['bail', 'required', 'string', 'min:4', 'regex:/\A[^\x00]{1,72}\z/', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'token.required' => __('account.reset.invalid'),
            'token.string' => __('account.reset.invalid'),
            'token.size' => __('account.reset.invalid'),
            'password.required' => __('account.password.create'),
            'password.string' => __('account.password.invalid'),
            'password.min' => __('account.password.min'),
            'password.regex' => __('account.password.invalid'),
            'password.confirmed' => __('account.reset.confirmed'),
        ];
    }
}
