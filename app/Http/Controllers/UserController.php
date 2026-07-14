<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\User\ResetPasswordRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected UserService $userService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = $this->userService->list(
            $this->filters($request, ['search', 'status', 'role', 'sort', 'direction']),
            $this->perPage($request)
        );

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user = $this->userService->create($data);

        if ($roles !== []) {
            $user->syncRoles($roles);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        $user->load('roles:id,name');

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $user->load('roles:id,name');

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validated();
        $roles = $data['roles'] ?? null;
        unset($data['roles']);

        $this->userService->update($user, $data);

        if ($roles !== null) {
            $user->syncRoles($roles);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $this->userService->delete($user);

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $this->userService->update($user, ['status' => $newStatus]);

        return redirect()
            ->back()
            ->with('success', "User status changed to {$newStatus}.");
    }

    public function resetPassword(ResetPasswordRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $this->userService->update($user, [
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Password reset successfully.');
    }
}
