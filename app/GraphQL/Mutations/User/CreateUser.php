<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\User;

use App\Models\User;
use App\DTO\UserData;
use App\Http\Resources\UserResource;
use App\Actions\User\StoreUserAction;

final readonly class CreateUser
{
    public function __construct(private StoreUserAction $action)
    {
    }

    public function __invoke(mixed $_, array $args): array
    {
        $data = UserData::from($args['input']);

        $user = $this->action->execute($data);

        return app(abstract: UserResource::class, parameters: ['resource' => $user])->resolve();
    }
}
