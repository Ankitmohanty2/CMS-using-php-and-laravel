# Enterprise CRM — Documentation

Welcome to the **Enterprise CRM** documentation. This folder explains how the application is built, how it works, and how to use or extend it.

## Quick links

| Document | What you'll learn |
|----------|-------------------|
| [Getting Started](01-getting-started.md) | Install, configure, run, and log in |
| [Folder Structure](02-folder-structure.md) | Full project layout and what each folder does |
| [How the App Works](03-application-flow.md) | Request flow, architecture, and design patterns |
| [Modules](04-modules.md) | Every CRM module and its features |
| [Tech Stack & Packages](05-tech-stack-and-packages.md) | Laravel, PHP, frontend libs, and Composer packages |
| [Database & Relationships](06-database-and-relationships.md) | Tables, models, and Eloquent relationships |
| [API Guide](07-api-guide.md) | REST API with Sanctum authentication |
| [Roles & Permissions](08-roles-permissions.md) | Spatie roles, permissions, and access control |
| [UI & Design System](09-ui-design-system.md) | Bootstrap 5 layout, components, and styling |

## What is this project?

**Enterprise CRM** is a production-ready Customer Relationship Management system built with **Laravel 12**. It helps teams manage:

- Customers, companies, and contacts  
- Leads and deal pipelines  
- Tasks, meetings, and calendar  
- Notes, emails, files, and reports  
- Users, roles, and permissions  

The app includes a **web dashboard** (Blade + Bootstrap 5) and a **REST API** (`/api/v1`) for mobile or third-party integrations.

## Default access

| Email | Password | Role |
|-------|----------|------|
| admin@crm.com | password | Admin |
| manager@crm.com | password | Manager |
| sales@crm.com | password | Sales Executive |

See [Getting Started](01-getting-started.md) for full setup and all demo accounts.

## Architecture at a glance

```
Browser / API Request
        ↓
   Routes (web.php / api.php)
        ↓
   Middleware (auth, verified, active)
        ↓
   Controller (thin)
        ↓
   Form Request + Policy
        ↓
   Service (business logic)
        ↓
   Repository / Model
        ↓
   MySQL Database
```

For details, read [How the App Works](03-application-flow.md).

## Need help?

1. Start with [Getting Started](01-getting-started.md) if you're setting up locally.  
2. Read [Folder Structure](02-folder-structure.md) to navigate the codebase.  
3. Use [Modules](04-modules.md) to understand each feature area.
