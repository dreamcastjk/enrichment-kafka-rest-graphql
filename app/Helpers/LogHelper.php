<?php

declare(strict_types=1);

namespace App\Helpers;

use App\DTO\LogData;
use Illuminate\Support\Facades\Log;

class LogHelper
{
    public function write(LogData $data): void
    {
        $channel = $data->channel;

        if (empty($channel)) {
            $channel = config(key: 'logging.default');
        }

        Log::channel($channel->value)->{$data->type->value}($data->message, $data->contextData);
    }
}
