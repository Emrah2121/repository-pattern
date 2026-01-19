<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Services\UserService;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index()
    {
        return UserResource::collection(
            $this->userService->index()
        );
    }

    public function store(UserRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'User created',
            'data' => new UserResource(
                $this->userService->store($request->validated())
            )
        ], 201);
    }

    public function show(int $id)
    {
        return new UserResource(
            $this->userService->show($id)
        );
    }

    public function update(UserRequest $request, int $id): JsonResponse
    {
        return response()->json([
            'message' => 'User updated',
            'data' => new UserResource(
                $this->userService->update($id, $request->validated())
            )
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->userService->destroy($id);

        return response()->json([
            'message' => 'User deleted'
        ]);
    }
}

