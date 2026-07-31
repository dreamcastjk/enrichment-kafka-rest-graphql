<?php

declare(strict_types=1);

namespace App\Contracts\Services\Client;

interface UserDataEnrichmentClient
{
    public function getUrl(): string;
}
