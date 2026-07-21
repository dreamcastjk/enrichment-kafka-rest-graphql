<?php

declare(strict_types=1);

namespace App\Console\Commands\Kafka\Producers;

use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\Message;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Attributes\Description;

#[Signature('app:people-producer')]
#[Description('Command description')]
class PeopleProducer extends Command
{
    public function handle(): void
    {
        $data = [
            'name' => 'Dmitriy',
            'surname' => 'Ushakov',
            'patronymic' => 'Vasilevich',
        ];

        $message = new Message(body: $data);

        Kafka::publish(broker: config(key: 'kafka.brokers'))
            ->onTopic(config(key: 'kafka.topic.fio'))
            ->withMessage($message)
            ->send();
    }
}
