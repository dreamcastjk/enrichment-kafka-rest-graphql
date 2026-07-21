<?php

declare(strict_types=1);

namespace App\Console\Commands\Kafka\Consumers;

use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;
use Illuminate\Console\Attributes\Signature;
use App\Kafka\Handlers\ProcessPeopleHandler;
use Illuminate\Console\Attributes\Description;

#[Signature('app:people-consumer')]
#[Description('Command description')]
class PeopleConsumer extends Command
{
    public function handle(): int
    {
        $consumer = Kafka::consumer(topics: [config(key: 'kafka.topic.fio')])
            ->withConsumerGroupId(config(key: 'kafka.consumer_group_id'))
            ->withHandler(new ProcessPeopleHandler)
            ->build();

        $consumer->consume();

        return self::SUCCESS;
    }
}
