# CRM Modules

A complete list of every module in Enterprise CRM, what it does, and where the code lives.

## 1. Authentication

| Feature | Details |
|---------|---------|
| Login / Register | Laravel Breeze |
| Forgot password | Email reset link |
| Email verification | Required for dashboard access |
| Profile | Name, email, phone, avatar upload |
| Remember me | Session persistence |
| Two-factor ready | Fields on `users` table |

**Routes:** `routes/auth.php`  
**Views:** `resources/views/auth/`  
**Controllers:** `app/Http/Controllers/Auth/`

---

## 2. Dashboard

| Feature | Details |
|---------|---------|
| KPI cards | Customers, leads, revenue, tasks, meetings, deals |
| Charts | Leads (6 months), deals by stage (Chart.js) |
| Recent lists | Leads, customers, meetings, activities |

**Route:** `GET /dashboard`  
**Controller:** `DashboardController`  
**Service:** `DashboardService::getStats()`  
**View:** `resources/views/dashboard/index.blade.php`

---

## 3. User Management

| Feature | Details |
|---------|---------|
| CRUD users | Create, edit, delete, list |
| Assign roles | Admin, Manager, Sales, etc. |
| Active/Inactive | Toggle user status |
| Reset password | Admin can reset |
| Avatar upload | Profile photo |

**Routes:** `users` resource + `toggle-status`, `reset-password`  
**Controller:** `UserController`  
**Service:** `UserService`

---

## 4. Roles & Permissions

| Feature | Details |
|---------|---------|
| 6 roles | Admin, Manager, Sales Executive, Support, Marketing, HR |
| 112 permissions | `module.action` format (e.g. `customers.create`) |
| Role editor | Assign permissions per role |

**Package:** Spatie Laravel Permission  
**Seeder:** `RolePermissionSeeder`  
**Controller:** `RoleController`

---

## 5. Customer Management

| Fields | Name, email, phone, company, website, industry, country, city, address, status, source, assigned user, notes, photo |
| Features | CRUD, search, filters, pagination, soft delete, restore, timeline |

**Routes:** `customers` resource + `restore`  
**Model:** `Customer`  
**Service:** `CustomerService`

---

## 6. Company Management

| Fields | Name, logo, industry, employees, revenue, location, website, description |
| Features | CRUD, contacts linked to company |

**Routes:** `companies` resource  
**Model:** `Company`

---

## 7. Contacts

| Fields | First name, last name, email, phone, department, designation |
| Features | Customer contacts, company contacts, multiple per company |

**Routes:** `contacts` resource  
**Model:** `Contact` (polymorphic `contactable`)

---

## 8. Lead Management

| Sources | Website, Facebook, Instagram, LinkedIn, referral, advertisement, walk-in, email, phone |
| Statuses | New, contacted, qualified, proposal, negotiation, won, lost |
| Features | CRUD, lead score, owner, follow-up date, activities, **convert to customer** |

**Routes:** `leads` resource + `POST leads/{lead}/convert`  
**Service:** `LeadService::convertToCustomer()`

---

## 9. Deal Pipeline

| Stages | New, qualified, proposal, negotiation, won, lost |
| Features | Kanban board, drag & drop, expected revenue, probability, closing date |

**Routes:** `deals` resource + `POST deals/{deal}/stage`  
**Service:** `DealService::updateStage()`  
**View:** `resources/views/deals/index.blade.php` (SortableJS)

---

## 10. Tasks

| Priorities | Low, medium, high, urgent |
| Statuses | Pending, in progress, completed, cancelled |
| Features | Assign, deadline, reminder, recurring, comments, attachments |

**Routes:** `tasks` resource + `POST tasks/{task}/comments`

---

## 11. Meetings

| Features | Schedule, Google Meet link, Zoom link, location, attendees, reminder |
| Views | List + calendar integration |

**Routes:** `meetings` resource  
**Calendar:** `GET /calendar`

---

## 12. Calendar

Shows meetings, tasks, follow-ups, and birthdays in monthly/weekly/daily views.

**Route:** `GET /calendar`  
**Controller:** `CalendarController`

---

## 13. Notes

| Features | Rich text content, private/shared, attach to customer/lead/deal/company |

**Routes:** `notes` resource

---

## 14. Activity Log

Every important action is logged: login, logout, create, edit, delete, export.

**Route:** `GET /activities`  
**Model:** `Activity`  
**Service:** `ActivityLogger`

---

## 15. Email Module

| Features | Send email, templates, bulk email, email history |

**Routes:** `emails/*` (compose, send, bulk, templates CRUD)

---

## 16. Notifications

| Features | Database notifications, mark as read, mark all read |

**Routes:** `notifications/*`

---

## 17. File Manager

| Features | Upload, download, preview, delete (images, PDF, Excel, Word) |

**Routes:** `files/*`  
**Service:** `FileManagerService`

---

## 18. Reports

| Report types | Customer, lead, sales, task, meeting, revenue, performance |
| Export formats | PDF (DomPDF), Excel, CSV |

**Routes:** `reports/{type}`, `reports/{type}/export/{format}`  
**Service:** `ReportService`

---

## 19. Settings

| Settings | Company name, logo, SMTP, currency (INR), timezone, language, theme |

**Routes:** `GET/PUT settings`  
**Service:** `SettingService`

---

## 20. REST API

Full CRUD API for all main modules. See [API Guide](07-api-guide.md).

**Base URL:** `/api/v1`  
**Auth:** Laravel Sanctum Bearer token
