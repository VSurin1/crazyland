<?php

namespace App\Http\Requests\Account;

use App\Domains\Account\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['phone' => PhoneNumber::normalize($this->input('phone'))]);
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'regex:'.PhoneNumber::PATTERN],
            'password' => ['required', 'string', 'regex:/\A[^\x00]{1,72}\z/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => __('account.phone.required'),
            'phone.string' => __('account.phone.invalid'),
            'phone.regex' => __('account.phone.invalid'),
            'password.required' => __('account.password.enter'),
            'password.string' => __('account.password.check'),
            'password.regex' => __('account.password.check'),
        ];
    }
}
