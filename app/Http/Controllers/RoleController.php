<?php

namespace App\Http\Controllers;

use App\Http\Requests\Role\UpdateRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->can('settings.view'), 403);

        $roles = Role::query()
            ->with('permissions:id,name')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function edit(Role $role): View
    {
        abort_unless(auth()->user()->can('settings.edit'), 403);

        $role->load('permissions:id,name');
        $permissions = Permission::query()->orderBy('name')->get()->groupBy(function (Permission $permission) {
            return explode('.', $permission->name)[0];
        });

        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        abort_unless(auth()->user()->can('settings.edit'), 403);

        $role->syncPermissions($request->validated('permissions'));

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role permissions updated successfully.');
    }
}
