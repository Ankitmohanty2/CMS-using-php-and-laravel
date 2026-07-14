# Folder Structure

This document explains the main folders and files in the Enterprise CRM project.

## Root overview

```
myapp/
├── app/                    # Application core (PHP)
├── bootstrap/              # Laravel bootstrap & app config
├── config/                 # Configuration files
├── database/               # Migrations, seeders, factories
├── docs/                   # This documentation folder
├── public/                 # Web root (index.php, css, js)
├── resources/views/        # Blade templates
├── routes/                 # Web & API routes
├── storage/                # Logs, cache, uploads
├── tests/                  # PHPUnit tests
├── .env                    # Environment variables
├── artisan                 # CLI entry point
├── composer.json           # PHP dependencies
└── README.md               # Project overview
```

## `app/` — Application code

```
app/
├── Helpers/
│   └── helpers.php              # Global helpers: setting(), format_currency(), user_avatar()
│
├── Http/
│   ├── Controllers/             # Web controllers (thin)
│   │   ├── Api/V1/              # REST API controllers
│   │   ├── Auth/                # Login, register, password (Breeze)
│   │   └── Concerns/            # Shared controller traits
│   ├── Middleware/
│   │   └── CheckUserActive.php  # Blocks inactive users
│   ├── Requests/                # Form validation per module
│   │   ├── Customer/
│   │   ├── Lead/
│   │   ├── Deal/
│   │   └── ...
│   └── Resources/               # API JSON transformers
│
├── Models/                      # Eloquent models
│   ├── User.php
│   ├── Customer.php
│   ├── Lead.php
│   ├── Deal.php
│   └── ...
│
├── Observers/                   # Auto activity logging on create/update/delete
│   ├── CustomerObserver.php
│   ├── LeadObserver.php
│   └── DealObserver.php
│
├── Policies/                    # Authorization (Spatie permissions)
│   ├── CustomerPolicy.php
│   ├── LeadPolicy.php
│   └── Concerns/ChecksModulePermission.php
│
├── Repositories/                # Data access layer
│   ├── Contracts/BaseRepositoryInterface.php
│   ├── BaseRepository.php
│   ├── CustomerRepository.php
│   └── ...
│
├── Services/                    # Business logic (main brain)
│   ├── DashboardService.php
│   ├── CustomerService.php
│   ├── LeadService.php
│   ├── DealService.php
│   ├── ActivityLogger.php
│   └── ...
│
├── Providers/
│   ├── AppServiceProvider.php
│   └── RepositoryServiceProvider.php
│
└── Traits/
    └── LogsActivity.php
```

## `database/` — Data layer

```
database/
├── migrations/          # 18+ table definitions
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── RolePermissionSeeder.php
│   ├── UserSeeder.php
│   ├── SettingSeeder.php
│   └── CrmDemoSeeder.php
├── factories/           # Test & demo data generators
└── Support/
    └── IndianFaker.php  # Indian names, cities, English CRM text
```

## `resources/views/` — Frontend templates

```
resources/views/
├── layouts/
│   ├── crm.blade.php           # Main authenticated layout
│   ├── guest-crm.blade.php     # Login/register layout
│   └── partials/
│       ├── sidebar.blade.php
│       ├── navbar.blade.php
│       └── alerts.blade.php
│
├── components/ui/              # Reusable UI components
│   ├── card.blade.php
│   ├── button.blade.php
│   ├── stat.blade.php
│   ├── table.blade.php
│   ├── badge.blade.php
│   └── ...
│
├── dashboard/                  # Dashboard page
├── customers/                  # Customer CRUD views
├── leads/                      # Lead CRUD views
├── deals/                      # Kanban + deal views
├── tasks/, meetings/, notes/   # Productivity modules
├── users/, roles/, settings/   # Admin modules
└── auth/                       # Login, register, password reset
```

## `routes/` — URL routing

| File | Purpose |
|------|---------|
| `web.php` | Browser routes (dashboard, CRUD, reports) |
| `api.php` | REST API `/api/v1/...` |
| `auth.php` | Breeze authentication routes |
| `console.php` | Artisan commands |

## `public/` — Public assets

```
public/
├── index.php       # Entry point
├── css/crm.css     # Design system (Inter, colors, layout)
├── js/crm.js       # Sidebar, confirm dialogs, Select2 init
└── storage/        # Symlink to uploaded files
```

## Key files to know

| File | Role |
|------|------|
| `bootstrap/app.php` | Middleware aliases, route registration |
| `config/permission.php` | Spatie permission config |
| `config/sanctum.php` | API token config |
| `.env` | Database, mail, app URL |

## Next

- [How the App Works](03-application-flow.md) — request lifecycle  
- [Database & Relationships](06-database-and-relationships.md) — tables and models
