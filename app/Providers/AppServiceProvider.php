<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Services\Client\AgifyUserClient;
use App\Enums\ExternalApi\EnrichmentType;
use App\Services\Client\GenderizeUserClient;
use App\Services\Client\NationalizeUserClient;
use App\Contracts\Services\Client\UserDataEnrichmentClient;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            abstract: UserDataEnrichmentClient::class,
            concrete: function (Application $app, array $params): UserDataEnrichmentClient {
                $clientClass = match ($params['type']) {
                    EnrichmentType::Agify => AgifyUserClient::class,
                    EnrichmentType::Genderize => GenderizeUserClient::class,
                    EnrichmentType::Nationalize => NationalizeUserClient::class,
                };

                return $this->app->make($clientClass);
            }
        );
    }

    public function boot(): void
    {
        Model::shouldBeStrict();
    }
}
