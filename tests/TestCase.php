<?php

namespace Tests;

use App\Enums\Gender;
use Illuminate\Support\Facades\Http;
use App\Services\Client\AgifyUserClient;
use App\Services\Client\GenderizeUserClient;
use App\Services\Client\NationalizeUserClient;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public const int ENRICHMENT_AGE = 99;

    public const Gender ENRICHMENT_GENDER = Gender::Male;

    public const array ENRICHMENT_COUNTRY = [
        [
            'country_id' => 'RU',
        ],
    ];

    public function fakeEnrichmentAPIs(string $name): void
    {
        $agifyClient = $this->app->make(AgifyUserClient::class);
        $nationalizeClient = $this->app->make(NationalizeUserClient::class);
        $genderizeClient = $this->app->make(GenderizeUserClient::class);

        Http::fake([
            $agifyClient->getUrl().'?name='.rawurlencode($name) => Http::response(body: ['age' => static::ENRICHMENT_AGE]),
            $nationalizeClient->getUrl().'?name='.rawurlencode($name) => Http::response(body: ['country' => static::ENRICHMENT_COUNTRY]),
            $genderizeClient->getUrl().'?name='.rawurlencode($name) => Http::response(body: ['gender' => static::ENRICHMENT_GENDER->value]),
        ]);
    }
}
