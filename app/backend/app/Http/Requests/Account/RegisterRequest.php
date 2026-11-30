<?php

namespace App\Http\Requests\Account;

use App\Domains\Account\Models\CustomerProfile;
use App\Domains\Account\PhoneNumber;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        $this->merge([
            'email' => is_string($email) ? Str::lower($email) : $email,
            'phone' => PhoneNumber::normalize($this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['bail', 'required', 'string', 'regex:'.PhoneNumber::PATTERN, Rule::unique(CustomerProfile::class)],
            'email' => ['bail', 'required', 'email', 'max:255', Rule::unique(User::class)],
            'location' => ['required', 'string', 'max:40'],
            'privacy_accepted' => ['accepted'],
            'password' => ['bail', 'required', 'string', 'min:4', 'regex:/\A[^\x00]{1,72}\z/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('account.name.required'),
            'name.string' => __('account.name.string'),
            'name.max' => __('account.name.max'),
            'phone.required' => __('account.phone.required'),
            'phone.string' => __('account.phone.invalid'),
            'phone.regex' => __('account.phone.invalid'),
            'phone.unique' => __('account.phone.unique'),
            'email.required' => __('account.email.required'),
            'email.email' => __('account.email.invalid'),
            'email.max' => __('account.email.max'),
            'email.unique' => __('account.email.unique'),
            'location.required' => __('account.location.required'),
            'location.string' => __('account.location.invalid'),
            'location.max' => __('account.location.invalid'),
            'privacy_accepted.accepted' => __('account.privacy.accepted'),
            'password.required' => __('account.password.create'),
            'password.string' => __('account.password.invalid'),
            'password.min' => __('account.password.min'),
            'password.regex' => __('account.password.invalid'),
        ];
    }
}
