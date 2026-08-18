<?php

declare(strict_types=1);

namespace App\Listeners\Logs;

use App\DTO\LogData;
use App\Helpers\LogHelper;
use App\Events\FioErrorEvent;
use App\Enums\Kafka\FioStatus;
use App\Enums\Logging\LogType;
use App\Enums\Logging\LogChannel;

class LogFailedFioValidationListener
{
    private readonly LogHelper $logHelper;

    public function __construct()
    {
        $this->logHelper = app(abstract: LogHelper::class);
    }

    public function handle(FioErrorEvent $event): void
    {
        $logData = LogData::from([
            'channel' => LogChannel::FioError,
            'type' => LogType::Error,
            'message' => FioStatus::Failed->value,
            'contextData' => [
                'body' => $event->data->body,
                'error' => $event->data->errorMessage,
            ],
        ]);

        $this->logHelper->write($logData);
    }
}
