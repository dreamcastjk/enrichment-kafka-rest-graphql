<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\DTO\UserData;
use App\DTO\FioErrorData;
use App\DTO\BaseUserData;
use App\Events\FioErrorEvent;
use Spatie\LaravelData\Optional;
use App\Enums\ExternalApi\EnrichmentType;
use App\Exceptions\FioClientErrorException;
use App\Contracts\Services\Client\UserDataEnrichmentClient;

class GetFullUserDataAction
{
    private readonly UserDataEnrichmentClient $agifyClient;

    private readonly UserDataEnrichmentClient $genderizeClient;

    private readonly UserDataEnrichmentClient $nationalizeClient;

    public function __construct()
    {
        $this->agifyClient = app(UserDataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Agify]);
        $this->genderizeClient = app(UserDataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Genderize]);
        $this->nationalizeClient = app(UserDataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Nationalize]);
    }

    public function execute(UserData $data): UserData
    {
        $ageData = null;
        $genderData = null;
        $nationalityData = null;

        $name = $data->name;

        if ($data->age instanceof Optional) {
            $ageData = $this->agifyClient->getData($name);
        }

        if ($data->gender instanceof Optional) {
            $genderData = $this->genderizeClient->getData($name);
        }

        if ($data->nationality instanceof Optional) {
            $nationalityData = $this->nationalizeClient->getData($name);
        }

        if ($this->hasError($ageData) || $this->hasError($genderData) || $this->hasError($nationalityData)) {
            $errorData = FioErrorData::from(['body' => $data->toArray(), 'errorMessage' => __(key: 'fio.client.error')]);

            FioErrorEvent::dispatch($errorData);

            return throw new FioClientErrorException(message: __(key: 'fio.client.error'));
        }

        $fullData = [
            ...$data->toArray(),
            'age' =>  is_null($ageData) ? $data->age : data_get(target: $ageData, key: 'age'),
            'gender' => is_null($genderData) ? $data->gender : data_get(target: $genderData, key: 'gender'),
            'nationality' => is_null($nationalityData) ? $data->nationality : data_get(target: $nationalityData, key: 'country.0.country_id')
        ];

        return UserData::from($fullData);
    }

    private function hasError(?array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        return ! is_null(data_get(target: $data, key: 'error'));
    }
}
