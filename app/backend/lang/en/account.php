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
    'registration' => [
        'subject' => 'Welcome to Crazy Land!',
        'created' => 'Your account is ready. Sign in with the phone number and password you used to register.',
    ],
    'reset' => [
        'subject' => 'Reset your Crazy Land password',
        'requested' => 'We received a request to reset your account password.',
        'action' => 'Create a new password',
        'expires' => 'This link is valid for :minutes minutes after the password reset request.',
        'ignore' => 'If you did not request a password reset, you can ignore this email.',
        'copy_link' => 'If the button does not work, copy this link into your browser.',
        'invalid' => 'This reset link is invalid or has expired. Request a new link.',
        'confirmed' => 'The passwords must match.',
    ],
];
