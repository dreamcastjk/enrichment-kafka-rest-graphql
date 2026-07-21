<?php

declare(strict_types=1);

namespace App\Actions\People;

use App\DTO\LogData;
use App\DTO\PeopleData;
use App\Helpers\LogHelper;
use App\DTO\BasePeopleData;
use App\Enums\Kafka\FioStatus;
use App\Kafka\Producers\FioProducer;
use App\Enums\ExternalApi\EnrichmentType;
use App\Exceptions\FioClientErrorException;
use App\Contracts\Services\Client\DataEnrichmentClient;

class GetFullPeopleDataAction
{
    private readonly FioProducer $fioProducer;

    private readonly LogHelper $logHelper;

    private readonly DataEnrichmentClient $agifyClient;

    private readonly DataEnrichmentClient $genderizeClient;

    private readonly DataEnrichmentClient $nationalizeClient;

    public function __construct()
    {
        $this->logHelper = app(abstract: LogHelper::class);
        $this->fioProducer = app(abstract: FioProducer::class);
        $this->agifyClient = app(abstract: DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Agify]);
        $this->genderizeClient = app(abstract: DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Genderize]);
        $this->nationalizeClient = app(abstract: DataEnrichmentClient::class, parameters: ['type' => EnrichmentType::Nationalize]);
    }

    public function execute(BasePeopleData $data): PeopleData
    {
        $ageData = $this->agifyClient->getData($data->name);
        $genderData = $this->genderizeClient->getData($data->name);
        $nationalityData = $this->nationalizeClient->getData($data->name);

        if ($this->hasError($ageData) || $this->hasError($genderData) || $this->hasError($nationalityData)) {
            $this->fioProducer->send(topic: config(key: 'kafka.topic.fio_failed'), body: $data->toArray());

            $logData = LogData::from([
                'channel' => 'fio_received',
                'message' => FioStatus::Failed->value,
                'contextData' => [
                    'error' => __(key: 'fio.client.error'),
                    'body' => $data->toArray(),
                ]
            ]);

            $this->logHelper->write($logData);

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
        return is_null(data_get(target: $data, key: 'error'));
    }
}
