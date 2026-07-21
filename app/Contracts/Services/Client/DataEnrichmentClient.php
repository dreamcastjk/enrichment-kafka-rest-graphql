<?php

declare(strict_types=1);

namespace App\Contracts\Services\Client;

interface DataEnrichmentClient
{
    public function getUrl(): string;
}
