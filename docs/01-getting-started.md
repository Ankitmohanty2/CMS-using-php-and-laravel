# Getting Started

This guide walks you through installing and running **Enterprise CRM** on your local machine (XAMPP or `php artisan serve`).

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP | 8.2 or higher |
| MySQL | 8.0+ |
| Composer | 2.x |
| Extensions | `pdo_mysql`, `mbstring`, `openssl`, `gd`, `zip`, `fileinfo` |

Node.js is **optional** — the UI loads Bootstrap, Chart.js, and other assets from CDN.

## Installation

### 1. Clone or open the project

```bash
cd C:\xampp\htdocs\myapp
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment file

Copy `.env.example` to `.env` if needed, then set:

```env
APP_NAME="Enterprise CRM"
APP_URL=http://localhost/myapp/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=enterprise_crm
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the database

In MySQL:

```sql
CREATE DATABASE enterprise_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Generate key and migrate

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

The `--seed` command loads:

- Roles and permissions (Spatie)  
- Demo users with Indian names  
- Company settings (INR, Asia/Kolkata)  
- Sample CRM data (customers, leads, deals, tasks, etc.)

### 6. Run the application

**Option A — XAMPP Apache**

Start Apache and MySQL, then open:

```
http://localhost/myapp/public
```

**Option B — Artisan serve**

```bash
php artisan serve
```

Then open:

```
http://127.0.0.1:8000
```

## Default login accounts

| Name | Email | Password | Role |
|------|-------|----------|------|
| Rajesh Sharma | admin@crm.com | password | Admin |
| Priya Patel | manager@crm.com | password | Manager |
| Amit Kumar | sales@crm.com | password | Sales Executive |
| Sneha Reddy | support@crm.com | password | Support |
| Vikram Singh | marketing@crm.com | password | Marketing |
| Anjali Nair | hr@crm.com | password | HR |

## Useful commands

```bash
# Clear caches
php artisan optimize:clear

# Re-seed demo data (fresh database)
php artisan migrate:fresh --seed

# Run tests
php artisan test

# List all routes
php artisan route:list
```

## Troubleshooting

| Problem | Solution |
|---------|----------|
| 500 error after install | Run `php artisan key:generate` and check `.env` DB credentials |
| Storage/avatar not showing | Run `php artisan storage:link` |
| Permission denied on pages | Log in as `admin@crm.com` or check user role |
| Inactive user blocked | User `status` must be `active` in the database |

## Next steps

- [Folder Structure](02-folder-structure.md) — understand the codebase  
- [Modules](04-modules.md) — explore CRM features  
- [API Guide](07-api-guide.md) — use the REST API
