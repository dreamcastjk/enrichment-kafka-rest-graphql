<?php

declare(strict_types=1);

namespace App\Actions\People;

use App\DTO\PeopleData;
use App\DTO\BasePeopleData;
use App\Enums\ExternalApi\EnrichmentType;
use App\Contracts\Services\Client\DataEnrichmentClient;

class GetFullPeopleDataAction
{
    

    public function execute(BasePeopleData $data): PeopleData
    {
        $ageData = app(abstract: DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Agify])
            ->getData($data->name);
        $genderData = app(abstract: DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Genderize])
            ->getData($data->name);
        $nationalityData = app(abstract: DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Nationalize])
            ->getData($data->name);

        $fullData = [
            ...$data->toArray(),
            'age' => data_get(target: $ageData, key: 'age'),
            'gender' => data_get(target: $genderData, key: 'gender'),
            'nationality' => data_get(target: $nationalityData, key: 'country.0.country_id')
        ];

        return PeopleData::from($fullData);
    }
}
