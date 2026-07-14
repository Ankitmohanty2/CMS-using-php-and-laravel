# Enterprise CRM

A production-ready **Customer Relationship Management** system built with **Laravel 12**, featuring a modern SaaS-style UI, role-based access control, and a full REST API.

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple)
![MySQL](https://img.shields.io/badge/MySQL-8-orange)

## Features

- Dashboard with KPIs and Chart.js analytics  
- Customer, company, and contact management  
- Lead pipeline with conversion to customer  
- Deal Kanban board (drag & drop)  
- Tasks, meetings, calendar, and notes  
- Email module with templates  
- File manager, reports (PDF/Excel/CSV)  
- Activity logging  
- Roles & permissions (Spatie)  
- REST API with Sanctum  

## Quick start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Open: `http://localhost/myapp/public` or `php artisan serve`

**Login:** `admin@crm.com` / `password`

## Documentation

Full documentation is in the **[docs/](docs/README.md)** folder:

| Guide | Description |
|-------|-------------|
| [Getting Started](docs/01-getting-started.md) | Installation & setup |
| [Folder Structure](docs/02-folder-structure.md) | Project layout |
| [How It Works](docs/03-application-flow.md) | Architecture & request flow |
| [Modules](docs/04-modules.md) | All CRM modules |
| [Tech Stack](docs/05-tech-stack-and-packages.md) | Packages & libraries |
| [Database](docs/06-database-and-relationships.md) | Tables & relationships |
| [API Guide](docs/07-api-guide.md) | REST API usage |
| [Roles & Permissions](docs/08-roles-permissions.md) | Access control |
| [UI Design](docs/09-ui-design-system.md) | Design system |

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 12, PHP 8.2 |
| Database | MySQL |
| Frontend | Blade, Bootstrap 5, Inter font |
| Auth | Laravel Breeze + Sanctum API |
| Permissions | Spatie Laravel Permission |
| Export | Maatwebsite Excel, DomPDF |

## Default accounts

| Email | Password | Role |
|-------|----------|------|
| admin@crm.com | password | Admin |
| manager@crm.com | password | Manager |
| sales@crm.com | password | Sales Executive |

## Tests

```bash
php artisan test
```

## License

MIT
