# Tech Stack & Packages

Everything used to build Enterprise CRM — backend, frontend, and third-party packages.

## Core stack

| Layer | Technology | Version |
|-------|------------|---------|
| Language | PHP | 8.2+ |
| Framework | Laravel | 12 |
| Database | MySQL | 8+ |
| ORM | Eloquent | (Laravel built-in) |
| Template engine | Blade | (Laravel built-in) |
| CSS framework | Bootstrap | 5.3 |
| Font | Inter | Google Fonts |

## Frontend libraries (CDN)

| Library | Purpose |
|---------|---------|
| Bootstrap 5 | Layout, forms, tables, modals |
| Bootstrap Icons | Sidebar and UI icons |
| Chart.js | Dashboard charts |
| SweetAlert2 | Confirm delete dialogs |
| Select2 | Enhanced dropdowns |
| jQuery | Required by Select2 and DataTables |
| SortableJS | Deals Kanban drag & drop |

## Composer packages (production)

### Laravel core

| Package | Purpose |
|---------|---------|
| `laravel/framework` ^12 | Core framework |
| `laravel/sanctum` ^4 | API token authentication |
| `laravel/tinker` ^2 | REPL for debugging |

### CRM-specific

| Package | Purpose |
|---------|---------|
| `spatie/laravel-permission` ^6 | Roles & permissions (Admin, Manager, etc.) |
| `yajra/laravel-datatables-oracle` ^12 | Server-side DataTables for large lists |
| `maatwebsite/excel` ^3.1 | Export/import Excel & CSV |
| `barryvdh/laravel-dompdf` ^3 | Generate PDF reports |

## Composer packages (development)

| Package | Purpose |
|---------|---------|
| `laravel/breeze` ^2 | Authentication scaffolding (Blade) |
| `fakerphp/faker` ^1 | Demo data generation |
| `phpunit/phpunit` ^11 | Automated testing |
| `laravel/pint` ^1 | Code style (PSR-12) |
| `laravel/pail` ^1 | Log viewer in terminal |
| `laravel/sail` ^1 | Docker dev environment (optional) |

## Laravel features used

| Feature | Used for |
|---------|----------|
| Resource Controllers | CRUD routes |
| Form Requests | Validation |
| Policies | Authorization |
| Middleware | Auth, active user check |
| Eloquent Relationships | hasMany, belongsTo, morphMany |
| Soft Deletes | Customers, leads, deals, etc. |
| Observers | Auto activity logging |
| Events / Mail / Notifications | Email module |
| Queues | Background jobs (database driver) |
| Sanctum | API authentication |
| API Resources | JSON responses |
| Seeders & Factories | Demo data |
| Caching | Settings cached via `Setting` model |

## Architecture patterns

| Pattern | Implementation |
|---------|----------------|
| MVC | Models, Views, Controllers |
| Service Layer | `app/Services/` |
| Repository Pattern | `app/Repositories/` |
| SOLID | Thin controllers, single-responsibility services |
| PSR-12 | PHP coding standard |

## Custom helpers

File: `app/Helpers/helpers.php`

```php
setting('currency')        // Get app setting
format_currency(50000)     // ₹50,000.00 INR
user_avatar()              // User profile image URL
```

## Demo data helpers

File: `database/Support/IndianFaker.php`

- Indian names (Rajesh Sharma, Priya Patel, etc.)  
- Indian cities (Mumbai, Bengaluru, Hyderabad)  
- Indian phone format (+91)  
- English CRM text (no Latin lorem ipsum)  
- Company names, industries, designations  

## Environment services

Configured in `.env`:

| Service | Default |
|---------|---------|
| `DB_CONNECTION` | mysql |
| `SESSION_DRIVER` | database |
| `QUEUE_CONNECTION` | database |
| `CACHE_STORE` | database |
| `MAIL_MAILER` | log (dev) |

## Next

- [Database & Relationships](06-database-and-relationships.md)  
- [UI & Design System](09-ui-design-system.md)
