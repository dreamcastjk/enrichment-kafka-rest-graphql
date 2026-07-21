<?php

declare(strict_types=1);

namespace App\Enums\ExternalApi;

enum EnrichmentType: string
{
    case Agify = 'agify';
    case Genderize = 'genderize';
    case Nationalize = 'nationalize';
}
