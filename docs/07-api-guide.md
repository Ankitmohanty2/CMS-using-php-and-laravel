# API Guide

REST API documentation for Enterprise CRM.

## Base URL

```
http://localhost/myapp/public/api/v1
```

Or with `php artisan serve`:

```
http://127.0.0.1:8000/api/v1
```

## Authentication

Enterprise CRM uses **Laravel Sanctum** token-based authentication.

### Login

```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "email": "admin@crm.com",
  "password": "password",
  "device_name": "mobile-app"
}
```

**Response:**

```json
{
  "token": "1|xxxxxxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Rajesh Sharma",
    "email": "admin@crm.com",
    "roles": [{"id": 1, "name": "Admin"}]
  }
}
```

### Use token on all requests

```http
Authorization: Bearer 1|xxxxxxxxxxxx
```

### Get current user

```http
GET /api/v1/auth/me
Authorization: Bearer {token}
```

### Logout

```http
POST /api/v1/auth/logout
Authorization: Bearer {token}
```

## Available endpoints

All endpoints below require `Authorization: Bearer {token}` and an **active** user.

| Resource | Endpoints |
|----------|-----------|
| Customers | `GET/POST /customers`, `GET/PUT/DELETE /customers/{id}` |
| Leads | `GET/POST /leads`, `GET/PUT/DELETE /leads/{id}` |
| Deals | `GET/POST /deals`, `GET/PUT/DELETE /deals/{id}` |
| Companies | `GET/POST /companies`, `GET/PUT/DELETE /companies/{id}` |
| Contacts | `GET/POST /contacts`, `GET/PUT/DELETE /contacts/{id}` |
| Tasks | `GET/POST /tasks`, `GET/PUT/DELETE /tasks/{id}` |
| Meetings | `GET/POST /meetings`, `GET/PUT/DELETE /meetings/{id}` |
| Notes | `GET/POST /notes`, `GET/PUT/DELETE /notes/{id}` |
| Users | `GET/POST /users`, `GET/PUT/DELETE /users/{id}` |

## Query parameters

List endpoints support:

| Parameter | Example | Description |
|-----------|---------|-------------|
| `search` | `?search=rajesh` | Text search |
| `status` | `?status=active` | Filter by status |
| `sort` | `?sort=created_at` | Sort column |
| `direction` | `?direction=desc` | asc or desc |
| `page` | `?page=2` | Pagination |
| `per_page` | `?per_page=15` | Items per page |

## Example: List customers

```http
GET /api/v1/customers?search=sharma&status=active&page=1
Authorization: Bearer {token}
```

**Response:**

```json
{
  "data": [
    {
      "id": 1,
      "name": "Shreya Kumar",
      "email": "shreya.kumar@gmail.com",
      "phone": "+91 9876543210",
      "status": "active",
      "company": {"id": 1, "name": "Lotus Traders"},
      "assigned_user": {"id": 3, "name": "Amit Kumar"}
    }
  ],
  "links": { ... },
  "meta": { "current_page": 1, "total": 20 }
}
```

## Example: Create lead

```http
POST /api/v1/leads
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Website Enquiry",
  "name": "Rahul Verma",
  "email": "rahul.verma@gmail.com",
  "phone": "+91 9123456789",
  "source": "website",
  "status": "new",
  "score": 60
}
```

## JSON Resources

API responses are formatted using classes in `app/Http/Resources/`:

- `CustomerResource`
- `LeadResource`
- `DealResource`
- `CompanyResource`
- `ContactResource`
- `TaskResource`
- `MeetingResource`
- `NoteResource`
- `UserResource`

## Error responses

| Code | Meaning |
|------|---------|
| 401 | Missing or invalid token |
| 403 | Permission denied or inactive user |
| 404 | Resource not found |
| 422 | Validation failed |

**Validation error example:**

```json
{
  "message": "The email field is required.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

## API controllers location

```
app/Http/Controllers/Api/V1/
├── AuthController.php
├── CustomerController.php
├── LeadController.php
├── DealController.php
└── ...
```

Routes defined in `routes/api.php`.

## Next

- [Roles & Permissions](08-roles-permissions.md) — API user access levels
