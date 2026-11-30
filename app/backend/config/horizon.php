<?php

return [
    'path' => 'horizon',

    'waits' => [
        'redis:mail' => 60,
    ],

    'defaults' => [],

    'environments' => [
        '*' => [
            'mail' => [
                'connection' => 'redis',
                'queue' => ['mail'],
                'balance' => false,
                'maxProcesses' => 1,
                'tries' => 3,
                'backoff' => 15,
                'timeout' => 60,
            ],
        ],
    ],
];
