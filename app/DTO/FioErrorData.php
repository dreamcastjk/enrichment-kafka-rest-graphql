<?php

declare(strict_types=1);

namespace App\DTO;

use Spatie\LaravelData\Data;

class FioErrorData extends Data
{
    public array $body;

    public array|string $errorMessage;
}
