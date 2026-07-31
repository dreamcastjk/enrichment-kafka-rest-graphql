<?php

declare(strict_types=1);

namespace App\Enums\Logging;

enum LogType: string
{
    case Info = 'info';
    case Error = 'error';
}
