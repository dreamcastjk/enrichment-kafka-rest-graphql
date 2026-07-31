<?php

declare(strict_types=1);

namespace App\Listeners\Kafka;

use App\Events\FioErrorEvent;
use App\Kafka\Producers\FioProducer;

class ProduceFailedFioListener
{
    private readonly FioProducer $fioProducer;

    public function __construct()
    {
        $this->fioProducer = app(abstract: FioProducer::class);
    }

    public function handle(FioErrorEvent $event): void
    {
        $this->fioProducer->send(
            topic: config(key: 'kafka.topic.fio_failed'),
            body: $event->data->body + ['error' => $event->data->errorMessage]
        );
    }
}
