<?php

declare(strict_types=1);

namespace App\Services\Client;

class NationalizeUserClient extends BaseUserDataEnrichmentClient
{
    public function getUrl(): string
    {
        return config(key: 'external_api.nationalize.url');
    }
}
