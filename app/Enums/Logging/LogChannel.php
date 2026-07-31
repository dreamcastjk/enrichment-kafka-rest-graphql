<?php

declare(strict_types=1);

namespace App\Enums\Logging;

enum LogChannel: string
{
    case FioReceived = 'fio_received';

    case FioError = 'fio_error';
}
