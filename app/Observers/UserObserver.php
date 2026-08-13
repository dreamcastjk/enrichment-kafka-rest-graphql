<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\User;
use App\Contracts\Services\Cache\UserCacheServiceContract;

class UserObserver
{
    public function __construct(private readonly UserCacheServiceContract $userCacheService)
    {
    }

    public function saved(User $user): void
    {
        $this->userCacheService->updateOrCreate($user);
    }

    public function deleted(User $user): void
    {
        $this->userCacheService->delete($user->id);
        $this->userCacheService->flushAll();
    }
}
