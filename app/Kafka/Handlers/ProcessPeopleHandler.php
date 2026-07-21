<?php

declare(strict_types=1);

namespace App\Kafka\Handlers;

use Exception;
use App\DTO\LogData;
use App\Helpers\LogHelper;
use App\DTO\BasePeopleData;
use App\Enums\Kafka\FioStatus;
use Junges\Kafka\Contracts\Handler;
use App\Kafka\Producers\FioProducer;
use App\Actions\People\StorePeopleAction;
use Illuminate\Support\Facades\Validator;
use Junges\Kafka\Contracts\MessageConsumer;
use Junges\Kafka\Contracts\ConsumerMessage;
use Illuminate\Validation\ValidationException;
use App\Actions\People\GetFullPeopleDataAction;

class ProcessPeopleHandler implements Handler
{
    private readonly LogHelper $logHelper;

    private readonly FioProducer $fioProducer;

    private readonly StorePeopleAction $storePeopleAction;

    private readonly GetFullPeopleDataAction $getFullPeopleDataAction;

    public function __construct()
    {
        $this->logHelper = app(abstract: LogHelper::class);
        $this->fioProducer = app(abstract: FioProducer::class);
        $this->storePeopleAction = app(abstract: StorePeopleAction::class);
        $this->getFullPeopleDataAction = app(abstract: GetFullPeopleDataAction::class);
    }

    public function __invoke(ConsumerMessage $message, MessageConsumer $consumer): void
    {
        $body = $message->getBody();

        $logData = LogData::from([
            'channel' => 'fio_received',
            'message' => FioStatus::Received->value,
            'contextData' => [
                'topic' => $message->getTopicName(),
                'partition' => $message->getPartition(),
                'offset' => $message->getOffset(),
                'body' => $body,
            ]
        ]);

        $this->logHelper->write($logData);

        $data = BasePeopleData::from($body);

        try {
            $this->processMessageData($body);

            $consumer->commit();
        } catch (Exception|ValidationException $exception) {
            $logData = LogData::from([
                'channel' => 'fio_error',
                'type' => 'error',
                'message' => FioStatus::Failed->value,
                'contextData' => [
                    'error' => $exception->getMessage(),
                    'body' => $body,
                ]
            ]);

            $this->logHelper->write($logData);

            $this->fioProducer->send(
                topic: config(key: 'kafka.topic.fio_failed'),
                body: $data->toArray() + ['error' => $exception->getMessage()]
            );

            if (! $exception instanceof ValidationException) {
                throw $exception;
            }
        }
    }

    private function processMessageData(array $data): void
    {
        $validator = $this->validateData($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $data = $this->getFullPeopleDataAction->execute(BasePeopleData::from($data));

        $this->storePeopleAction->execute($data);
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
