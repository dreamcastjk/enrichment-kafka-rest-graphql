<?php

declare(strict_types=1);

namespace App\Enums\Kafka;

enum FioStatus: string
{
    case Received = 'kafka.fio.received';
    case Failed = 'kafka.fio.failed';
    case Processed = 'kafka.fio.processing';
}
