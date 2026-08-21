<?php

declare(strict_types=1);

use App\Models\User;
use App\DTO\UserData;
use App\Enums\Gender;
use App\Observers\UserObserver;
use App\Contracts\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->repository = $this->app->make(UserRepository::class);
});

it('Calls user observer saved method after user repository store', function (): void {
    $this->observerSpy = $this->spy(UserObserver::class);

    $data = UserData::from([
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
        'age' => 19,
        'nationality' => 'RU',
        'gender' => Gender::Male,
    ]);

    $this->repository->store($data);

    $this->observerSpy->shouldHaveReceived(method: 'saved');
});

it('Calls user observer saved method after user repository update', function (): void {
    $this->observerSpy = $this->spy(UserObserver::class);

    $user = User::factory()->create();

    $data = UserData::from([
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
        'age' => 19,
        'nationality' => 'RU',
        'gender' => Gender::Male,
    ]);

    $this->repository->update($user, $data);

    $this->observerSpy->shouldHaveReceived(method: 'saved');
});

it('Calls user observer deleted method after user repository delete', function (): void {
    $this->observerSpy = $this->spy(UserObserver::class);

    $user = User::factory()->create();

    $this->repository->delete($user);

    $this->observerSpy->shouldHaveReceived(method: 'deleted');
});
