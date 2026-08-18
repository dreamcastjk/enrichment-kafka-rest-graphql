<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\UserRepository;
use Illuminate\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Services\Client\AgifyUserClient;
use App\Services\Cache\UserCacheService;
use App\Enums\ExternalApi\EnrichmentType;
use App\Services\Client\GenderizeUserClient;
use App\Services\Client\NationalizeUserClient;
use App\Contracts\Services\Cache\UserCacheServiceContract;
use App\Contracts\Services\Client\UserDataEnrichmentClient;
use App\Contracts\UserRepository as UserRepositoryContract;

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

        $this->app->bind(abstract: UserRepositoryContract::class, concrete: UserRepository::class);

        $this->app->singleton(abstract: UserCacheServiceContract::class, concrete: UserCacheService::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict();
    }
}
