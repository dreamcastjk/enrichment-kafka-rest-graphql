<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Enums\ExternalApi\EnrichmentType;
use App\Contracts\Services\Client\AgifyClientUser;
use App\Contracts\Services\Client\GenderizeClientUser;
use App\Contracts\Services\Client\NationalizeClientUser;
use App\Contracts\Services\Client\UserDataEnrichmentClient;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            abstract: UserDataEnrichmentClient::class,
            concrete: function (Application $app, array $params): UserDataEnrichmentClient {
                $clientClass = match ($params['type']) {
                    EnrichmentType::Agify => AgifyClientUser::class,
                    EnrichmentType::Genderize => GenderizeClientUser::class,
                    EnrichmentType::Nationalize => NationalizeClientUser::class,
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
