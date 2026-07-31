<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Queue\SerializesModels;
use Junges\Kafka\Contracts\KafkaMessage;
use Illuminate\Foundation\Events\Dispatchable;

class FioReceivedEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly KafkaMessage $message)
    {

    }
}
