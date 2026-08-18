<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\User;

use App\Models\User;
use App\DTO\UserData;
use App\Contracts\UserRepository;
use App\Http\Resources\UserResource;
use App\Actions\User\UpdateUserAction;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Container\CircularDependencyException;

final readonly class UpdateUser
{
    public function __construct(private UpdateUserAction $action, private UserRepository $userRepository)
    {
    }

    /**
     * @throws BindingResolutionException
     * @throws CircularDependencyException
     */
    public function __invoke(mixed $_, array $args): array
    {
        $data = UserData::from($args['input']);

        $user = $this->userRepository->findById(id: data_get($args, key: 'id'));

        $updatedUser = $this->action->execute($user, $data);

        return app(abstract: UserResource::class, parameters: ['resource' => $user])->resolve();
    }
}
