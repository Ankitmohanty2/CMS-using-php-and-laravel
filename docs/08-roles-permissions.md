# Roles & Permissions

How access control works in Enterprise CRM using **Spatie Laravel Permission**.

## Roles

| Role | Description |
|------|-------------|
| **Admin** | Full access to everything |
| **Manager** | Almost full access (cannot delete settings) |
| **Sales Executive** | Customers, leads, deals, tasks, meetings, notes |
| **Support** | View-heavy access, customer support tasks |
| **Marketing** | Leads, campaigns-related modules |
| **HR** | Users and HR-related views |

## Permission format

Permissions follow the pattern:

```
{module}.{action}
```

### Modules

```
users, customers, companies, contacts, leads, deals,
tasks, meetings, notes, emails, reports, settings,
files, activities
```

### Actions

```
create, view, edit, delete, export, import, assign, approve
```

### Examples

| Permission | Meaning |
|------------|---------|
| `customers.view` | Can view customer list and details |
| `customers.create` | Can add new customers |
| `leads.edit` | Can update leads |
| `deals.delete` | Can delete deals |
| `reports.export` | Can export reports |
| `settings.edit` | Can change app settings |

**Total:** 14 modules × 8 actions = **112 permissions**

## Role permission summary

### Admin

- All 112 permissions

### Manager

- All permissions **except** `settings.delete`

### Sales Executive

- Full access to: customers, leads, deals, tasks, meetings, notes  
- View companies, view/create files, view reports  
- View and create activities  

### Support

- View and edit customers, contacts  
- View leads, companies, users  
- Manage tasks and meetings  
- View reports and files  

### Marketing

- Focus on leads and customer visibility  
- View reports  

### HR

- User management focused permissions  

Full mapping is in `database/seeders/RolePermissionSeeder.php`.

## How authorization works

### 1. Policies

Each model has a Policy in `app/Policies/`:

```php
// CustomerPolicy uses ChecksModulePermission trait
public function create(User $user): bool
{
    return $user->can('customers.create');
}
```

Controllers call:

```php
$this->authorize('create', Customer::class);
```

### 2. Middleware aliases

Registered in `bootstrap/app.php`:

```php
'role' => RoleMiddleware::class,
'permission' => PermissionMiddleware::class,
'role_or_permission' => RoleOrPermissionMiddleware::class,
'active' => CheckUserActive::class,
```

### 3. Blade / route protection

```php
@can('customers.create')
    <a href="{{ route('customers.create') }}">Add Customer</a>
@endcan
```

Or on routes:

```php
Route::middleware(['permission:customers.view'])->group(...)
```

## Assigning roles to users

Via seeder (`UserSeeder`) or admin UI (`UserController`):

```php
$user->assignRole('Sales Executive');
```

Or multiple:

```php
$user->syncRoles(['Manager']);
```

## Managing role permissions

**Route:** `GET /roles` → list roles  
**Route:** `GET /roles/{role}/edit` → edit permissions  
**Controller:** `RoleController`

## Active user check

Even with correct permissions, users with `status = inactive` are blocked by `CheckUserActive` middleware (HTTP 403).

## Default demo accounts

| Email | Role |
|-------|------|
| admin@crm.com | Admin |
| manager@crm.com | Manager |
| sales@crm.com | Sales Executive |
| support@crm.com | Support |
| marketing@crm.com | Marketing |
| hr@crm.com | HR |

All passwords: `password`

## Next

- [UI & Design System](09-ui-design-system.md)
