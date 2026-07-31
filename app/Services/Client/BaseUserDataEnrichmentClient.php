<?php

declare(strict_types=1);

namespace App\Services\Client;

use Illuminate\Support\Facades\Http;
use App\Contracts\Services\Client\UserDataEnrichmentClient;

abstract class BaseUserDataEnrichmentClient implements UserDataEnrichmentClient
{
    public function getData(string $name): array
    {
        return Http::get(url: $this->getUrl(), query: ['name' => $name])->throw()->json();
    }
}
