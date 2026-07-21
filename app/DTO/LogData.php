<?php

declare(strict_types=1);

namespace App\DTO;

use Spatie\LaravelData\Data;

class LogData extends Data
{
    public string $channel = '';
    public string $type = 'info';
    public string $message;
    public array $contextData = [];
}
