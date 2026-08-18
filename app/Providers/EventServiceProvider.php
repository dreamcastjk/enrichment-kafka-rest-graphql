<?php

declare(strict_types=1);

namespace App\Providers;

use App\Events\FioErrorEvent;
use App\Events\FioReceivedEvent;
use App\Listeners\Logs\LogReceivedFioListener;
use App\Listeners\Kafka\ProduceFailedFioListener;
use App\Listeners\Logs\LogFailedFioValidationListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        FioReceivedEvent::class => [
            LogReceivedFioListener::class,
        ],
        FioErrorEvent::class => [
            LogFailedFioValidationListener::class,
            ProduceFailedFioListener::class,
        ],
    ];

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
