<?php

declare(strict_types=1);

namespace App\Kafka\Handlers;

use Exception;
use App\DTO\UserData;
use App\DTO\FioErrorData;
use App\Events\FioErrorEvent;
use App\Events\FioReceivedEvent;
use Junges\Kafka\Contracts\Handler;
use App\Actions\User\StoreUserAction;
use Illuminate\Support\Facades\Validator;
use Junges\Kafka\Contracts\ConsumerMessage;
use Junges\Kafka\Contracts\MessageConsumer;
use Illuminate\Validation\ValidationException;

class ProcessUserHandler implements Handler
{
    public function __invoke(ConsumerMessage $message, MessageConsumer $consumer): void
    {
        FioReceivedEvent::dispatch($message);

        try {
            $data = UserData::from($message->getBody());

            $this->processMessageData($data);

            $consumer->commit();
        } catch (ValidationException $exception) {
            $errorData = FioErrorData::from([
                'body' => $message->getBody(),
                'errorMessage' => $exception->errors(),
            ]);

            FioErrorEvent::dispatch($errorData);

            $consumer->commit();
        } catch (Exception $exception) {
            $errorData = FioErrorData::from([
                'body' => $message->getBody(),
                'errorMessage' => $exception->getMessage(),
            ]);

            FioErrorEvent::dispatch($errorData);

            throw $exception;
        }
    }

    private function processMessageData(UserData $data): void
    {
        $validator = $this->validateData($data->toArray());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        app(abstract: StoreUserAction::class)->execute($data);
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
