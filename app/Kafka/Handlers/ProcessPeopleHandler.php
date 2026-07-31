<?php

declare(strict_types=1);

namespace App\Kafka\Handlers;

use Exception;
use App\DTO\FioErrorData;
use App\DTO\BasePeopleData;
use App\Events\FioReceivedEvent;
use Junges\Kafka\Contracts\Handler;
use App\Events\FioErrorEvent;
use App\Actions\People\StorePeopleAction;
use Illuminate\Support\Facades\Validator;
use Junges\Kafka\Contracts\MessageConsumer;
use Junges\Kafka\Contracts\ConsumerMessage;
use Illuminate\Validation\ValidationException;
use App\Actions\People\GetFullPeopleDataAction;

class ProcessPeopleHandler implements Handler
{
    public function __invoke(ConsumerMessage $message, MessageConsumer $consumer): void
    {
        FioReceivedEvent::dispatch($message);

        try {
            $data = BasePeopleData::from($message->getBody());

            $this->processMessageData($data);

            $consumer->commit();
        } catch (Exception|ValidationException $exception) {
            $errorData = FioErrorData::from(['body' => $message->getBody(), 'errorMessage' => $exception->getMessage()]);

            FioErrorEvent::dispatch($errorData);

            if (! $exception instanceof ValidationException) {
                throw $exception;
            }
        }
    }

    private function processMessageData(BasePeopleData $data): void
    {
        $validator = $this->validateData($data->toArray());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $data = app(abstract: GetFullPeopleDataAction::class)->execute($data);

        app(abstract: StorePeopleAction::class)->execute($data);
    }

    private function validateData(array $data)
    {
        return Validator::make($data, rules: [
            'name' => ['required', 'string', 'bail', 'min:2', 'max:255'],
            'surname' => ['required', 'string', 'bail', 'min:2', 'max:255'],
            'patronymic' => ['nullable', 'string'],
        ]);
    }
}
