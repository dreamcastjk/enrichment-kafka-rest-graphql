<?php

declare(strict_types=1);

namespace App\Console\Commands\Kafka\Consumers;

use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;
use App\Kafka\Handlers\ProcessUserHandler;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Attributes\Description;

#[Signature('app:fio-consumer')]
#[Description('Consumes users from kafka topic')]
class FioConsumer extends Command
{
    public function handle(): int
    {
        $consumer = Kafka::consumer(topics: [config(key: 'kafka.topic.fio')])
            ->withConsumerGroupId(config(key: 'kafka.consumer_group_id'))
            ->withHandler(new ProcessUserHandler)
            ->build();

        $consumer->consume();

        return self::SUCCESS;
    }
}
