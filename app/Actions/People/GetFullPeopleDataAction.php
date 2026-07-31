<?php

declare(strict_types=1);

namespace App\Actions\People;

use App\DTO\PeopleData;
use App\DTO\FioErrorData;
use App\DTO\BasePeopleData;
use App\Events\FioErrorEvent;
use App\Enums\ExternalApi\EnrichmentType;
use App\Exceptions\FioClientErrorException;
use App\Contracts\Services\Client\DataEnrichmentClient;

class GetFullPeopleDataAction
{
    public function execute(BasePeopleData $data): PeopleData
    {
        $name = $data->name;

        $ageData = app(DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Agify])->getData($name);
        $genderData = app(DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Genderize])->getData($name);
        $nationalityData = app(DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Nationalize])->getData($name);

        if ($this->hasError($ageData) || $this->hasError($genderData) || $this->hasError($nationalityData)) {
            $errorData = FioErrorData::from(['body' => $data->toArray(), 'errorMessage' => __(key: 'fio.client.error')]);

            FioErrorEvent::dispatch($errorData);

            return throw new FioClientErrorException(message: __(key: 'fio.client.error'));
        }

        $fullData = [
            ...$data->toArray(),
            'age' => data_get(target: $ageData, key: 'age'),
            'gender' => data_get(target: $genderData, key: 'gender'),
            'nationality' => data_get(target: $nationalityData, key: 'country.0.country_id')
        ];

        return PeopleData::from($fullData);
    }

    private function hasError(array $data): bool
    {
        return ! is_null(data_get(target: $data, key: 'error'));
    }
}
