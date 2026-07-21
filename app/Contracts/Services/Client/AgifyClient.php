<?php

declare(strict_types=1);

namespace App\Contracts\Services\Client;

use App\Services\Client\BaseDataEnrichmentClient;

class AgifyClient extends BaseDataEnrichmentClient
{
    public function getUrl(): string
    {
        return config(key: 'external_api.agify.url');
    }

}
