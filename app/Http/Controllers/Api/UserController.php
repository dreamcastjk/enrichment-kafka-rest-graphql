<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\DTO\UserData;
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

class UserController extends Controller
{
    public function index(UserListRequest $request, GetUserPaginatedListAction $action): JsonResponse
    {
        $query = UserSearchQuery::from($request->validated() + ['page' => $request->query(key: 'page', default: 1)]);

        $list = $action->execute($query);

        return $this->successResponse(data: UserResource::collection(resource: $list));
    }

    public function store(UserRequest $request, StoreUserAction $action)
    {
        $data = UserData::from($request->validated());

        $user = $action->execute($data);

        return $this->successResponse(data: UserResource::make($user), statusCode: Response::HTTP_CREATED);
    }

    public function update(UserRequest $request, User $user, UpdateUserAction $action)
    {
        $data = UserData::from($request->validated());

        $user = $action->execute($user, $data);

        return $this->successResponse(data: UserResource::make($user));
    }

    public function destroy(int $id, DeleteUserAction $action): JsonResponse
    {
        $action->execute($id);

        return $this->successResponse(statusCode: Response::HTTP_NO_CONTENT);
    }
}
