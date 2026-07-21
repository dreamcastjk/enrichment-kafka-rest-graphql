<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Enums\ExternalApi\EnrichmentType;
use App\Contracts\Services\Client\AgifyClient;
use App\Contracts\Services\Client\GenderizeClient;
use App\Contracts\Services\Client\NationalizeClient;
use App\Contracts\Services\Client\DataEnrichmentClient;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            abstract: DataEnrichmentClient::class,
            concrete: function (Application $app, array $params): DataEnrichmentClient {
                $clientClass = match ($params['type']) {
                    EnrichmentType::Agify => AgifyClient::class,
                    EnrichmentType::Genderize => GenderizeClient::class,
                    EnrichmentType::Nationalize => NationalizeClient::class,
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
