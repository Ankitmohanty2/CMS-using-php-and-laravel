# How the Application Works

This document explains the request flow, architecture layers, and design patterns used in Enterprise CRM.

## High-level flow

```mermaid
flowchart TD
    A[User Browser or API Client] --> B[Routes]
    B --> C[Middleware]
    C --> D[Controller]
    D --> E[Form Request Validation]
    D --> F[Policy Authorization]
    E --> G[Service Layer]
    F --> G
    G --> H[Repository / Eloquent]
    H --> I[(MySQL)]
    G --> J[Activity Logger]
    D --> K[Blade View or JSON Resource]
    K --> A
```

## Layer responsibilities

### 1. Routes

- **`routes/web.php`** — Dashboard, CRUD pages, reports, settings  
- **`routes/api.php`** — REST endpoints under `/api/v1`  
- **`routes/auth.php`** — Login, register, password reset (Breeze)

All protected web routes use:

```php
middleware(['auth', 'verified', 'active'])
```

- `auth` — user must be logged in  
- `verified` — email must be verified  
- `active` — user `status` must be `active`

### 2. Controllers (thin)

Controllers only handle HTTP concerns:

- Receive the request  
- Authorize via Policy  
- Validate via Form Request  
- Call the Service  
- Return view redirect or JSON  

**Example:** `CustomerController@store` does not contain business logic — it delegates to `CustomerService::create()`.

### 3. Form Requests

Located in `app/Http/Requests/{Module}/`.

- `StoreCustomerRequest` — rules for creating a customer  
- `UpdateLeadRequest` — rules for updating a lead  
- Enum validation for status, source, stage, priority, etc.

### 4. Policies

Located in `app/Policies/`.

Each policy uses Spatie permissions like:

- `customers.view`
- `customers.create`
- `leads.edit`
- `deals.delete`

The `ChecksModulePermission` trait provides standard `viewAny`, `create`, `update`, `delete` methods.

### 5. Services (business logic)

Located in `app/Services/`.

| Service | Responsibility |
|---------|----------------|
| `CustomerService` | CRUD, search, filters, soft delete restore |
| `LeadService` | CRUD, `convertToCustomer()` |
| `DealService` | CRUD, `updateStage()` for Kanban |
| `DashboardService` | KPI stats, chart data |
| `ActivityLogger` | Log login, CRUD, exports |
| `ReportService` | Generate PDF/Excel/CSV reports |
| `EmailService` | Send email, bulk email, history |

### 6. Repositories

Located in `app/Repositories/`.

Abstract data access for:

- Customer, Lead, Deal, Company, Task, Meeting, User

`BaseRepository` provides: `all`, `paginate`, `find`, `create`, `update`, `delete`, `restore`.

### 7. Models (Eloquent)

Located in `app/Models/`.

- Define fillable fields, casts, relationships  
- Use `SoftDeletes` where applicable  
- `User` uses `HasRoles` (Spatie) and `HasApiTokens` (Sanctum)

### 8. Observers

`CustomerObserver`, `LeadObserver`, `DealObserver` automatically log create/update/delete to the `activities` table via `ActivityLogger`.

## Web vs API

| Aspect | Web | API |
|--------|-----|-----|
| Auth | Session (Breeze) | Sanctum Bearer token |
| Response | Blade HTML + redirects | JSON via API Resources |
| Routes | `routes/web.php` | `routes/api.php` |
| Controllers | `app/Http/Controllers/` | `app/Http/Controllers/Api/V1/` |

Both paths share the **same Services** and **Policies**.

## Example: Create a customer

1. User submits form at `POST /customers`  
2. `CustomerController@store` runs  
3. `StoreCustomerRequest` validates name, email, status, etc.  
4. `CustomerPolicy@create` checks `customers.create` permission  
5. `CustomerService::create($data)` saves record, sets `created_by`  
6. `CustomerObserver` logs activity  
7. Redirect to `customers.index` with success flash  

## Design patterns used

| Pattern | Where |
|---------|-------|
| MVC | Models, Views, Controllers |
| Service Layer | `app/Services/` |
| Repository | `app/Repositories/` |
| Form Request | Validation |
| Policy | Authorization |
| Observer | Activity logging |
| API Resource | JSON transformation |
| Soft Delete | Customers, leads, deals, etc. |

## Global helpers

Defined in `app/Helpers/helpers.php`:

```php
setting('company_name')           // Read from settings table
format_currency(15000)            // ₹15,000.00 INR
user_avatar($user)                // Avatar URL or generated initials
```

## Next

- [Modules](04-modules.md) — feature breakdown  
- [Roles & Permissions](08-roles-permissions.md) — access control
