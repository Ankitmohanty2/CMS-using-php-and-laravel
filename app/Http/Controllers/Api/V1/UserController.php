<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected UserService $userService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);

        $users = $this->userService->list(
            $this->filters($request, ['search', 'status', 'role', 'sort', 'direction']),
            $this->perPage($request)
        );

        return UserResource::collection($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user = $this->userService->create($data);

        if ($roles !== []) {
            $user->syncRoles($roles);
        }

        return response()->json([
            'message' => 'User created successfully.',
            'data' => new UserResource($user->load('roles:id,name')),
        ], 201);
    }

    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        $user->load('roles:id,name');

        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $this->authorize('update', $user);

        $data = $request->validated();
        $roles = $data['roles'] ?? null;
        unset($data['roles']);

        $updated = $this->userService->update($user, $data);

        if ($roles !== null) {
            $updated->syncRoles($roles);
        }

        return response()->json([
            'message' => 'User updated successfully.',
            'data' => new UserResource($updated->load('roles:id,name')),
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        $this->userService->delete($user);

        return response()->json(['message' => 'User deleted successfully.']);
    }
}
