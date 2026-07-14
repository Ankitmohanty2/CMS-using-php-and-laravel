<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * @var list<string>
     */
    private array $modules = [
        'users', 'customers', 'companies', 'contacts', 'leads', 'deals',
        'tasks', 'meetings', 'notes', 'emails', 'reports', 'settings',
        'files', 'activities',
    ];

    /**
     * @var list<string>
     */
    private array $actions = [
        'create', 'view', 'edit', 'delete', 'export', 'import', 'assign', 'approve',
    ];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = collect();

        foreach ($this->modules as $module) {
            foreach ($this->actions as $action) {
                $permissions->push(
                    Permission::create([
                        'name' => "{$module}.{$action}",
                        'guard_name' => 'web',
                    ])
                );
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $grant = fn (Role $role, array $names) => $role->givePermissionTo(
            $permissions->whereIn('name', $names)->all()
        );

        $admin = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->givePermissionTo($permissions->all());

        $manager = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $manager->givePermissionTo(
            $permissions->reject(fn (Permission $permission) => $permission->name === 'settings.delete')->all()
        );

        $salesExecutive = Role::create(['name' => 'Sales Executive', 'guard_name' => 'web']);
        $grant($salesExecutive, [
            'customers.create', 'customers.view', 'customers.edit', 'customers.export', 'customers.assign',
            'companies.view',
            'contacts.create', 'contacts.view', 'contacts.edit',
            'leads.create', 'leads.view', 'leads.edit', 'leads.delete', 'leads.export', 'leads.assign',
            'deals.create', 'deals.view', 'deals.edit', 'deals.assign',
            'tasks.create', 'tasks.view', 'tasks.edit', 'tasks.assign',
            'meetings.create', 'meetings.view', 'meetings.edit',
            'notes.create', 'notes.view', 'notes.edit', 'notes.delete',
            'activities.create', 'activities.view',
            'files.view', 'files.create',
            'reports.view',
        ]);

        $support = Role::create(['name' => 'Support', 'guard_name' => 'web']);
        $grant($support, [
            'users.view',
            'customers.view', 'customers.edit',
            'companies.view',
            'contacts.view', 'contacts.edit',
            'leads.view',
            'deals.view',
            'tasks.create', 'tasks.view', 'tasks.edit', 'tasks.assign',
            'meetings.create', 'meetings.view', 'meetings.edit',
            'notes.create', 'notes.view', 'notes.edit',
            'emails.view',
            'reports.view',
            'files.view', 'files.create',
            'activities.view', 'activities.create',
        ]);

        $marketing = Role::create(['name' => 'Marketing', 'guard_name' => 'web']);
        $grant($marketing, [
            'users.view',
            'customers.view', 'customers.export',
            'companies.view',
            'contacts.view',
            'leads.create', 'leads.view', 'leads.edit', 'leads.export', 'leads.import',
            'deals.view',
            'tasks.view',
            'meetings.view',
            'notes.create', 'notes.view', 'notes.edit',
            'emails.create', 'emails.view', 'emails.edit',
            'reports.view', 'reports.export',
            'files.view', 'files.create',
            'activities.view', 'activities.create',
        ]);

        $hr = Role::create(['name' => 'HR', 'guard_name' => 'web']);
        $grant($hr, [
            'users.view', 'users.edit', 'users.export',
            'customers.view',
            'companies.view',
            'tasks.view',
            'meetings.view',
            'notes.view',
            'reports.view', 'reports.export',
            'activities.view',
        ]);
    }
}
