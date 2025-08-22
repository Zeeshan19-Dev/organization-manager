# Multi-Organization Contacts and Notes Application - Design Document

## System Architecture Overview

### Tech Stack
- **Backend**: Laravel 12 + PHP 8.2  
- **Frontend**: React 19 + TypeScript + Inertia.js  
- **Styling**: Tailwind CSS (black & white only) + shadcn/ui  
- **Database**: SQLite (default) with MySQL option for production  
- **Authentication**: Laravel Breeze + spatie/laravel-permission  
- **Testing**: PHPUnit  
- **Code Quality**: Laravel Pint  
- **Development Environment**: Laravel Sail (Docker-based)
- **Development Tools**: Horizon (Queue Monitoring), Telescope (Debugging), Debugbar (Development)

---

## Development Environment

### Laravel Sail
The project includes Laravel Sail for consistent Docker-based development:

- **Services**: PHP 8.4, MySQL 8.0, Redis, Mailpit, Selenium
- **Ports**: Web (80), Vite (5173), MySQL (3306), Redis (6379), Mailpit (8025)
- **Benefits**: Consistent environment across team members, easy service management
- **Configuration**: `docker-compose.yml`, `sail.env`, executable `sail` script

**Quick Start:**
```bash
cp sail.env .env
chmod +x sail
./sail up -d
./sail artisan migrate:fresh --seed
```

For complete Sail documentation, see [SAIL_SETUP.md](SAIL_SETUP.md).

---

## Core Models & Relationships

### 1. Organizations
- Fields: `id`, `name`, `slug` (unique), `owner_user_id`, `timestamps`  
- Relationships:
  - One-to-many with users (via pivot)  
  - One-to-many with contacts  
- Roles: `ROLE_ADMIN`, `ROLE_MEMBER` (helpers defined in model)

### 2. Users
- Default Breeze fields  
- Many-to-many with organizations (pivot)  
- One-to-many with contacts (via created_by / updated_by)  
- One-to-many with contact_notes  

### 3. Organization User (Pivot)
- Fields: `organization_id`, `user_id`, `role`, `timestamps`  
- Roles:
  - **Admin** → full access  
  - **Member** → view + notes only  

### 4. Contacts
- Fields: `id`, `organization_id`, `first_name`, `last_name`, `email` (unique per org), `phone`, `avatar_path`, `created_by`, `updated_by`, `timestamps`  
- Belongs to organization (scoped)  
- One-to-many with notes and meta  
- Constants for validation and pagination  

### 5. Contact Notes
- Fields: `id`, `contact_id`, `user_id`, `body`, `timestamps`  
- Belongs to contact and user  

### 6. Contact Meta
- Fields: `id`, `contact_id`, `key`, `value`, `timestamps`  
- Limit: Up to 5 key/value pairs per contact  

---

## Constants & Enums

### `AppConstants.php`
Centralized constants for:  
- HTTP status codes  
- Error codes (e.g., `DUPLICATE_EMAIL`)  
- Session keys  
- File storage paths  
- Validation rules  

### Model-Level Constants
Each model includes constants for field limits, validation rules, and role handling.  
This reduces magic numbers and improves maintainability.

---

## Data Scoping

- **CurrentOrganization Service**  
  Handles resolving and persisting the active organization in session.  

- **SetCurrentOrganization Middleware**  
  Ensures all requests operate in the context of the current organization.  

- **BelongsToOrganization Trait**  
  Applies global scope filtering and auto-sets `organization_id` during create/update.  

This pattern guarantees strict data isolation across organizations.

---

## Routes

### Authentication
- `/login`, `/register`, `/logout`

### Organizations
- `GET /organizations` → list  
- `POST /organizations` → create  
- `POST /organizations/{id}/switch` → switch  

### Contacts
- Full CRUD (`index`, `create`, `store`, `show`, `edit`, `update`, `delete`)  
- `POST /contacts/{id}/duplicate` → duplicate handling  

### Notes
- Create, update, delete notes (scoped to contact + organization)  

### Meta
- Add/remove custom fields 

---

## Duplicate Handling Flow

1. User creates a contact with an existing email.  
2. Server checks uniqueness (case-insensitive, within org).  
3. If duplicate found → return **422** with payload:  
   ```json
   {
     "code": "DUPLICATE_EMAIL",
     "existing_contact_id": <id>
   }

```
