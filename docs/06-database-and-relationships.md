# Database & Relationships

Tables, models, and how data is connected in Enterprise CRM.

## Main tables

| Table | Purpose |
|-------|---------|
| `users` | CRM users (name, email, role, avatar, status) |
| `roles` | Spatie roles (Admin, Manager, etc.) |
| `permissions` | Spatie permissions (`customers.create`, etc.) |
| `companies` | Company records |
| `customers` | Customer records |
| `contacts` | Polymorphic contacts (company or customer) |
| `leads` | Sales leads |
| `lead_activities` | Activity timeline per lead |
| `deals` | Sales deals / pipeline |
| `tasks` | Tasks (polymorphic link to lead/deal/customer) |
| `task_comments` | Comments on tasks |
| `meetings` | Scheduled meetings |
| `meeting_attendees` | Meeting ↔ user pivot |
| `notes` | Notes (polymorphic) |
| `attachments` | File uploads (polymorphic) |
| `activities` | System activity log |
| `email_templates` | Email templates |
| `email_histories` | Sent email log |
| `settings` | App settings (key/value) |
| `notifications` | Laravel database notifications |
| `personal_access_tokens` | Sanctum API tokens |

## Relationship diagram

```mermaid
erDiagram
    Company ||--o{ Customer : has
    Customer ||--o{ Lead : has
    Customer ||--o{ Deal : has
    User ||--o{ Customer : assigns
    User ||--o{ Lead : owns
    User ||--o{ Deal : owns
    User ||--o{ Task : assigned
    Lead ||--o{ LeadActivity : has
    Lead ||--o| Deal : converts_to
    Company ||--o{ Contact : has
    Customer ||--o{ Contact : has
    Customer ||--o{ Note : has
    Lead ||--o{ Note : has
    Deal ||--o{ Note : has
```

## Model relationships (code)

### Company

```php
hasMany(Customer::class)
hasMany(Lead::class)
hasMany(Deal::class)
morphMany(Contact::class, 'contactable')
morphMany(Note::class, 'notable')
```

### Customer

```php
belongsTo(Company::class)
belongsTo(User::class, 'assigned_to')
hasMany(Lead::class)
hasMany(Deal::class)
morphMany(Contact::class, 'contactable')
morphMany(Note::class, 'notable')
morphMany(Meeting::class, 'meetingable')
morphMany(Task::class, 'taskable')
```

### Lead

```php
belongsTo(Customer::class)
belongsTo(Company::class)
belongsTo(User::class, 'owner_id')
hasMany(LeadActivity::class)
hasMany(Deal::class)
```

### Deal

```php
belongsTo(Customer::class)
belongsTo(Company::class)
belongsTo(Lead::class)
belongsTo(User::class, 'owner_id')
```

### User

```php
hasMany(Customer::class, 'assigned_to')
hasMany(Lead::class, 'owner_id')
hasMany(Deal::class, 'owner_id')
hasMany(Task::class, 'assigned_to')
// Spatie: roles(), permissions()
```

## Soft deletes

These models use `SoftDeletes`:

- `users`
- `companies`
- `customers`
- `contacts`
- `leads`
- `deals`
- `tasks`
- `meetings`
- `notes`
- `attachments`

## Enums (status fields)

### Lead status

`new`, `contacted`, `qualified`, `proposal`, `negotiation`, `won`, `lost`

### Deal stage

`new`, `qualified`, `proposal`, `negotiation`, `won`, `lost`

### Task priority

`low`, `medium`, `high`, `urgent`

### Task status

`pending`, `in_progress`, `completed`, `cancelled`

### Customer status

`active`, `inactive`, `prospect`

## Seeders

| Seeder | Loads |
|--------|-------|
| `RolePermissionSeeder` | 6 roles, 112 permissions |
| `UserSeeder` | 6 demo users (Indian names) |
| `SettingSeeder` | Company name, INR, timezone |
| `CrmDemoSeeder` | ~10 companies, 20 customers, 30 leads, 15 deals, etc. |

Run all seeders:

```bash
php artisan migrate --seed
```

## Migrations location

```
database/migrations/
```

18 custom migrations + Laravel default (users, cache, jobs) + Spatie permission tables + Sanctum tokens + notifications.

## Next

- [API Guide](07-api-guide.md)  
- [Roles & Permissions](08-roles-permissions.md)
