<?php

declare(strict_types=1);

namespace App\Services\Client;

class GenderizeUserClient extends BaseUserDataEnrichmentClient
{
    public function getUrl(): string
    {
        return config(key: 'external_api.genderize.url');
    }
}
