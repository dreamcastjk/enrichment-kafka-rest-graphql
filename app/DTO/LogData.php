<?php

declare(strict_types=1);

namespace App\DTO;

use Spatie\LaravelData\Data;
use App\Enums\Logging\LogType;
use App\Enums\Logging\LogChannel;

class LogData extends Data
{
    public LogChannel $channel;

    public LogType $type = LogType::Info;

    public string $message;

    public array $contextData = [];
}
