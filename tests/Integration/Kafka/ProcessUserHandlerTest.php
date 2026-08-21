<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Str;
use App\Events\FioErrorEvent;
use Junges\Kafka\Facades\Kafka;
use App\Events\FioReceivedEvent;
use Junges\Kafka\Message\Message;
use Illuminate\Support\Facades\Event;
use App\Kafka\Handlers\ProcessUserHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Отдельная, медленная группа - не гоняем на каждый коммит, только
// перед мержем/в CI. Смотри Pest.php - там нужно зарегистрировать
// возможность фильтровать по группе: pest --group=kafka-integration
uses()->group('kafka-integration')->in(__DIR__);

/**
 * Публикует сообщение в СВЕЖИЙ, уникальный для теста топик и сразу же
 * забирает его тем же handler'ом через реальный consumer.
 *
 * Уникальный топик (а не только уникальный group_id) - осознанное
 * решение: dev-Kafka хранит сообщения между прогонами тестов
 * (volume kafka_data в docker-compose.yml). Общий топик означал бы
 * риск словить СТАРОЕ сообщение из прошлого прогона раньше свежего.
 */
function produceAndConsumeOnce(array $body): void
{
    $topic = 'test-fio-'.Str::uuid()->toString();
    $groupId = 'test-group-'.Str::uuid()->toString();

    Kafka::publish(config('kafka.brokers'))
        ->onTopic($topic)
        ->withMessage(new Message(body: $body))
        ->send();

    $consumer = Kafka::consumer([$topic])
        ->withConsumerGroupId($groupId)
        ->withHandler(new ProcessUserHandler)
        ->withMaxMessages(1) // иначе consume() зависнет в тесте навсегда
        ->withMaxTime(10) // гарантированный выход, если сообщение не пришло
        ->withOption('auto.offset.reset', 'earliest') // новая группа должна читать с самого начала
        ->build();

    $consumer->consume();
}

it('creates a user and dispatches FioReceivedEvent for a valid message', function (): void {
    Event::fake([FioReceivedEvent::class, FioErrorEvent::class]);

    $this->fakeEnrichmentAPIs('Ivan');

    produceAndConsumeOnce([
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
    ]);

    $this->assertDatabaseHas(User::class, [
        'name' => 'Ivan',
        'surname' => 'Ivanov',
    ]);

    Event::assertDispatched(FioReceivedEvent::class);
    Event::assertNotDispatched(FioErrorEvent::class);
});

it('dispatches exactly one FioErrorEvent and does NOT create a user when validation fails', function (): void {
    Event::fake([FioReceivedEvent::class, FioErrorEvent::class]);

    produceAndConsumeOnce([
        'name' => 'I', // короче min:2 - провалит validateData() внутри handler'а
        'surname' => 'Ivanov',
        'patronymic' => null,
    ]);

    Event::assertDispatched(FioReceivedEvent::class);

    // РОВНО один раз - до фикса дублирования событие летело дважды
    // (из processMessageData() и повторно из общего catch-блока).
    Event::assertDispatchedTimes(FioErrorEvent::class, 1);

    Event::assertDispatched(FioErrorEvent::class, function (FioErrorEvent $event): bool {
        // errorMessage теперь массив ошибок валидатора (field => messages),
        // а не строка - формат изменился вместе с $exception->errors()
        return array_key_exists('name', $event->data->errorMessage);
    });

    $this->assertDatabaseMissing(User::class, ['surname' => 'Ivanov']);
});

it('commits the offset after a validation failure so the poison message is not redelivered', function (): void {
    Event::fake([FioReceivedEvent::class, FioErrorEvent::class]);

    $topic = 'test-fio-'.Str::uuid()->toString();
    $groupId = 'test-group-'.Str::uuid()->toString();

    Kafka::publish(config('kafka.brokers'))
        ->onTopic($topic)
        ->withMessage(new Message(body: ['name' => 'I', 'surname' => 'Ivanov']))
        ->send();

    // Первый прогон - обрабатывает невалидное сообщение, коммитит offset
    Kafka::consumer([$topic])
        ->withConsumerGroupId($groupId)
        ->withHandler(new ProcessUserHandler)
        ->withMaxMessages(1)
        ->withMaxTime(10)
        ->withOption('auto.offset.reset', 'earliest')
        ->build()
        ->consume();

    // Второй прогон - ТЕМ ЖЕ group_id. Если offset закоммитился верно,
    // новых сообщений для этой группы больше нет, и withMaxMessages(1)
    // должен либо сразу завершиться, либо не найти ничего за таймаут -
    // то есть FioReceivedEvent НЕ должен продиспатчиться повторно.
    Kafka::consumer([$topic])
        ->withConsumerGroupId($groupId)
        ->withHandler(new ProcessUserHandler)
        ->withMaxMessages(1)
        ->withMaxTime(5) // не ждём вечно, если сообщений действительно нет
        ->build()
        ->consume();

    Event::assertDispatchedTimes(FioReceivedEvent::class, 1);
});

it('dispatches FioErrorEvent and does NOT create a user for a structurally malformed message', function (): void {
    Event::fake([FioReceivedEvent::class, FioErrorEvent::class]);

    // Отсутствует обязательное поле 'name' целиком (не просто пустая
    // строка) - UserData::from() падает ДО собственной validateData()
    // handler'а, с исключением, отличным от ValidationException,
    // поэтому catch-блок диспатчит FioErrorEvent и повторно пробрасывает
    // исключение. Consumer-фреймворк (mateusjunges/laravel-kafka) это
    // исключение глотает внутри executeMessage() (failed() -> report() ->
    // return false), поэтому consume() сам по себе НЕ бросает - проверяем
    // только наблюдаемые эффекты.
    produceAndConsumeOnce([
        'surname' => 'Ivanov',
    ]);

    Event::assertDispatched(FioReceivedEvent::class);
    Event::assertDispatched(FioErrorEvent::class);

    $this->assertDatabaseMissing(User::class, ['surname' => 'Ivanov']);
});
