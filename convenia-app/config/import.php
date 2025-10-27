<?php

declare(strict_types = 1);

return [
    'chunk_size_default' => env('IMPORT_CHUNK_SIZE_DEFAULT', 5),

    'collaborator' => [
        'if_errors_skip' => true,
        'headers'        => [
            'name',
            'email',
            'cpf',
            'city',
            'state',
        ],
        'validation_rules' => [
            'cpf_regex'  => '/\D+/',
            'cpf_length' => 11,
        ],
    ],
];
