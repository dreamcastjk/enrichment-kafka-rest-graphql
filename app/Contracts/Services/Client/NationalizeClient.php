<?php

declare(strict_types=1);

namespace App\Contracts\Services\Client;

use App\Services\Client\BaseDataEnrichmentClient;

class NationalizeClient extends BaseDataEnrichmentClient
{
    public function getUrl(): string
    {
        return config(key: 'external_api.nationalize.url');
    }
}
