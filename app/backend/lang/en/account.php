<?php

return [
    'name' => [
        'required' => 'Enter your first and last name.',
        'string' => 'Enter your name as text.',
        'max' => 'Your name must be no more than :max characters.',
    ],
    'phone' => [
        'required' => 'Enter your phone number.',
        'invalid' => 'Enter a phone number in the format +380 50 123 45 67.',
        'unique' => 'This phone number is already registered.',
    ],
    'email' => [
        'required' => 'Enter your email address.',
        'invalid' => 'Check your email address.',
        'max' => 'Your email address must be no more than :max characters.',
        'unique' => 'This email address is already registered.',
    ],
    'location' => [
        'required' => 'Choose an entertainment center.',
        'invalid' => 'Choose an available entertainment center.',
    ],
    'privacy' => [
        'accepted' => 'Confirm that you have read the privacy policy.',
    ],
    'password' => [
        'create' => 'Create a password.',
        'enter' => 'Enter your password.',
        'min' => 'Your password must be at least :min characters long.',
        'invalid' => 'Shorten your password or use different characters.',
        'check' => 'Check your password.',
    ],
    'login' => [
        'invalid' => 'The phone number or password is incorrect.',
    ],
];
