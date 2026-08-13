<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\DTO\UserData;
use OpenApi\Attributes as OA;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\UserRequest;
use App\DTO\Query\UserSearchQuery;
use App\Http\Resources\UserResource;
use App\Http\Controllers\Controller;
use App\Actions\User\StoreUserAction;
use App\Actions\User\DeleteUserAction;
use App\Actions\User\UpdateUserAction;
use App\Http\Requests\UserListRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Actions\User\GetUserPaginatedListAction;

#[OA\Tag(name: 'Users', description: 'Управление пользователями')]
class UserController extends Controller
{

    #[OA\Get(
        path: '/api/users',
        summary: 'Получить постраничный список пользователей',
        tags: ['Users'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 1, minimum: 1),
            ),
            new OA\Parameter(
                name: 'name',
                description: 'Поиск по ФИО (name+surname+patronymic одновременно)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string'),
            ),
            new OA\Parameter(
                name: 'age',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', maximum: 100, minimum: 1),
            ),
            new OA\Parameter(
                name: 'gender',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['male', 'female']),
            ),
            new OA\Parameter(
                name: 'nationality',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Постраничный список пользователей',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/UserResource'),
                        ),
                        new OA\Property(
                            property: 'links',
                            properties: [
                                new OA\Property(property: 'first', type: 'string', example: '/?page=1', nullable: true),
                                new OA\Property(property: 'last', type: 'string', example: '/?page=1', nullable: true),
                                new OA\Property(property: 'prev', type: 'string', nullable: true),
                                new OA\Property(property: 'next', type: 'string', nullable: true),
                            ],
                            type: 'object',
                        ),
                        new OA\Property(
                            property: 'meta',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(property: 'last_page', type: 'integer', example: 1),
                                new OA\Property(property: 'from', type: 'integer', example: 1),
                                new OA\Property(property: 'per_page', type: 'integer', example: 5),
                                new OA\Property(property: 'total', type: 'integer', example: 1),
                                new OA\Property(property: 'to', type: 'integer', example: 1),
                                new OA\Property(property: 'path', type: 'string', example: '/'),
                            ],
                            type: 'object',
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 422, description: 'Ошибка валидации параметров запроса'),
        ],
    )]
    public function index(UserListRequest $request, GetUserPaginatedListAction $action): JsonResponse
    {
        $query = UserSearchQuery::from($request->validated() + ['page' => $request->query(key: 'page', default: 1)]);

        $list = $action->execute($query);

        return $this->successResponse(data: UserResource::collection(resource: $list));
    }

    #[OA\Post(
        path: '/api/users',
        summary: 'Создать нового пользователя',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UserRequest'),
        ),
        tags: ['Users'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Пользователь успешно создан',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/UserResource'),
                    ],
                ),
            ),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ],
    )]
    public function store(UserRequest $request, StoreUserAction $action)
    {
        $data = UserData::from($request->validated());

        $user = $action->execute($data);

        return $this->successResponse(data: UserResource::make($user), statusCode: Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: '/api/users/{user}',
        summary: 'Обновить пользователя',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UserRequest'),
        ),
        tags: ['Users'],
        parameters: [
            new OA\Parameter(
                name: 'user',
                description: 'ID пользователя',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Пользователь успешно обновлён',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/UserResource'),
                    ],
                ),
            ),
            new OA\Response(response: 404, description: 'Пользователь не найден'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ],
    )]
    public function update(UserRequest $request, User $user, UpdateUserAction $action)
    {
        $data = UserData::from($request->validated());

        $user = $action->execute($user, $data);

        return $this->successResponse(data: UserResource::make($user));
    }

    #[OA\Delete(
        path: '/api/users/{user}',
        summary: 'Удалить пользователя',
        tags: ['Users'],
        parameters: [
            new OA\Parameter(
                name: 'user',
                description: 'ID пользователя',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
            ),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Пользователь успешно удалён'),
            new OA\Response(response: 404, description: 'Пользователь не найден'),
        ],
    )]
    public function destroy(User $user, DeleteUserAction $action): JsonResponse
    {
        $action->execute($user->id);

        return $this->successResponse(statusCode: Response::HTTP_NO_CONTENT);
    }
}
