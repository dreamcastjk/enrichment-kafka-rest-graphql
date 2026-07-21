<?php

declare(strict_types=1);

return [
    'agify' => [
        'url' => env(key: 'EXTERNAL_API_AGIFY_URL', default: 'https://api.agify.io'),
    ],
    'genderize' => [
        'url' => env(key: 'EXTERNAL_API_GENDERIZE_URL', default: 'https://api.genderize.io'),
    ],
    'nationalize' => [
        'url' => env(key: 'EXTERNAL_API_NATIONALIZE_URL', default: 'https://api.nationalize.io'),
    ],
];
