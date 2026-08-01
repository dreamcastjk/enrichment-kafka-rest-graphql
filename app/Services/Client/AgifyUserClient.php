<?php

declare(strict_types=1);

namespace App\Services\Client;

class AgifyUserClient extends BaseUserDataEnrichmentClient
{
    public function getUrl(): string
    {
        return config(key: 'external_api.agify.url');
    }

}
