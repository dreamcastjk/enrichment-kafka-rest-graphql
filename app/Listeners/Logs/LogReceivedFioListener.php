<?php

declare(strict_types=1);

namespace App\Listeners\Logs;

use App\DTO\LogData;
use App\Helpers\LogHelper;
use App\Enums\Kafka\FioStatus;
use App\Events\FioReceivedEvent;
use App\Enums\Logging\LogChannel;

class LogReceivedFioListener
{
    private readonly LogHelper $logHelper;

    public function __construct()
    {
        $this->logHelper = app(abstract: LogHelper::class);
    }

    public function handle(FioReceivedEvent $event): void
    {
        $logData = LogData::from([
            'channel' => LogChannel::FioReceived,
            'message' => FioStatus::Received->value,
            'contextData' => [
                'topic' => $event->message->getTopicName(),
                'partition' => $event->message->getPartition(),
                'offset' => $event->message->getOffset(),
                'body' => $event->message->getBody(),
            ],
        ]);

        $this->logHelper->write($logData);
    }
}
