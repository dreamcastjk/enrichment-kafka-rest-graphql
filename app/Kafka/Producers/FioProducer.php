<?php

declare(strict_types=1);

namespace App\Kafka\Producers;

use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\Message;

class FioProducer
{
    public function send(string $topic, array $body): void
    {
        Kafka::publish(broker: config(key: 'kafka.brokers'))
            ->onTopic($topic)
            ->withMessage(new Message(body: $body))
            ->send();
    }
}
