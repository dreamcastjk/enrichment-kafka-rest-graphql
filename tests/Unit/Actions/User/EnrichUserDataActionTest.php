<?php

declare(strict_types=1);

use Tests\TestCase;
use App\DTO\UserData;
use App\Actions\User\EnrichUserDataAction;

test('Enrich user data', function (): void {
    Http::preventStrayRequests();

    $data = UserData::from([
        'name' => fake()->name(),
        'surname' => fake()->name(),
        'patronymic' => fake()->name(),
    ]);

    $this->fakeEnrichmentAPIs($data->name);

    $userData = $this->app->make(EnrichUserDataAction::class)->execute($data);

    expect($userData->age)->toBe(TestCase::ENRICHMENT_AGE)
        ->and($userData->gender)->toBe(TestCase::ENRICHMENT_GENDER)
        ->and($userData->nationality)->toBe(data_get(target: TestCase::ENRICHMENT_COUNTRY, key: '0.country_id'));
});
