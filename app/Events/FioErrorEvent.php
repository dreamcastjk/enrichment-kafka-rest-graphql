<?php

declare(strict_types=1);

namespace App\Events;

use App\DTO\FioErrorData;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class FioErrorEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly FioErrorData $data)
    {
    }
}
