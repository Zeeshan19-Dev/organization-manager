# Multi-Organization Contacts and Notes Application

A Laravel-based multi-tenant contacts and notes management system with strict organization isolation.

## Features

- **Multi-Organization Support**: Users can belong to multiple organizations with role-based access
- **Contact Management**: Full CRUD operations for contacts with avatar upload support
- **Notes System**: Add, edit, and delete notes for contacts (users can only manage their own notes)
- **Custom Fields**: Up to 5 key-value pairs per contact for flexible data storage
- **Duplicate Prevention**: Automatic detection and blocking of duplicate emails within organizations
- **Organization Switching**: Seamless switching between organizations with session persistence
- **Role-Based Access Control**: Admin and Member roles with different permissions
- **Modern UI**: Built with React, TypeScript, Tailwind CSS, and shadcn/ui components

## Tech Stack

- **Backend**: Laravel 12 + PHP 8.2
- **Frontend**: React 19 + TypeScript + Inertia.js
- **Styling**: Tailwind CSS (black & white only) + shadcn/ui
- **Database**: SQLite (default) with MySQL option
- **Authentication**: Laravel Breeze + spatie/laravel-permission
- **File Storage**: Laravel Storage with public disk for avatars
- **Testing**: PHPUnit
- **Code Quality**: Laravel Pint
- **Development Tools**: Laravel Sail (Docker), Horizon (Queue Monitoring), Telescope (Debugging), Debugbar (Development)

## Installation

### Option 1: Traditional Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd multi-org-contacts
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install --legacy-peer-deps
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Storage setup**
   ```bash
   php artisan storage:link
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   npm run dev
   ```

### Option 2: Laravel Sail (Recommended)

Laravel Sail provides a Docker-based development environment for consistent development across different machines.

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd multi-org-contacts
   ```

2. **Setup Sail environment**
   ```bash
   cp sail.env .env
   chmod +x sail
   ```

3. **Start Sail services**
   ```bash
   ./sail up -d
   ```

4. **Install dependencies**
   ```bash
   ./sail composer install
   ./sail npm install --legacy-peer-deps
   ```

5. **Generate application key**
   ```bash
   ./sail artisan key:generate
   ```

6. **Setup database and storage**
   ```bash
   ./sail artisan migrate:fresh --seed
   ./sail artisan storage:link
   ```

7. **Build frontend assets**
   ```bash
   ./sail npm run build
   ```

8. **Access the application**
   - **Web App**: http://localhost
   - **Vite Dev Server**: http://localhost:5173

**Sail Commands:**
```bash
./sail up -d          # Start services
./sail down           # Stop services
./sail artisan        # Run Artisan commands
./sail test           # Run tests
./sail shell          # Access container shell
```

For detailed Sail documentation, see [SAIL_SETUP.md](SAIL_SETUP.md).

## Default Credentials

After seeding, you can log in with:

**Admin User (Full Access):**
- **Email**: `admin@example.com`
- **Password**: `password`
- **Role**: Admin (can manage organizations, contacts, custom fields, and all notes)

**Member User (Limited Access):**
- **Email**: `member@example.com`
- **Password**: `password`
- **Role**: Member (can view contacts and manage their own notes only)

## Key Features

### Organization Scoping
- **CurrentOrganization Service**: Manages the current organization context in the session
- **SetCurrentOrganization Middleware**: Automatically sets organization context for authenticated routes
- **BelongsToOrganization Trait**: Applies global scoping to models, ensuring all queries are organization-scoped

### Duplicate Email Handling
The system automatically prevents duplicate emails within the same organization:
1. **Detection**: Case-insensitive email comparison within organization scope
2. **Response**: Returns HTTP 422 with specific payload: `{"code": "DUPLICATE_EMAIL", "existing_contact_id": 123}`
3. **Logging**: Records duplicate attempts for audit purposes
4. **Frontend**: Redirects to existing contact's detail page

## Development Tools

### Laravel Sail
Docker-based development environment providing consistent development across different machines.
- **Services**: PHP 8.4, MySQL 8.0, Redis, Mailpit, Selenium
- **Quick Start**: `./sail up -d` to start all services
- **Documentation**: See [SAIL_SETUP.md](SAIL_SETUP.md)

### Laravel Horizon
Queue monitoring and management dashboard for Redis-based queues.
- **Access**: `/horizon` (demo@example.com)
- **Features**: Real-time queue monitoring, job metrics, failed job management

### Laravel Telescope
Application debugging and monitoring tool for comprehensive application insights.
- **Access**: `/telescope` (demo@example.com)
- **Features**: Request/response monitoring, database queries, exceptions, mail logging

### Laravel Debugbar
Development debugging toolbar displaying application information in real-time.
- **Features**: Request info, database queries, session data, route information
- **Access**: Automatically displayed in development mode

For detailed package documentation, see [PACKAGES_SETUP.md](PACKAGES_SETUP.md).

## Testing

Run the test suite:

```bash
# All tests
php artisan test

# Specific test classes
php artisan test --filter="ContactModelTest"
php artisan test --filter="DuplicateEmailTest"

# Feature tests only
php artisan test --testsuite=Feature

# Unit tests only
php artisan test --testsuite=Unit
```

### Required Tests
- **Cross-organization isolation**: Ensures organizations cannot access each other's data
- **Duplicate email handling**: Verifies exact 422 payload structure and logging

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Organizations
- `GET /organizations` - List user's organizations
- `POST /organizations` - Create new organization
- `POST /organizations/{id}/switch` - Switch current organization

### Contacts
- `GET /contacts` - List contacts (scoped to current org)
- `GET /contacts/create` - Contact creation form
- `POST /contacts` - Store contact
- `GET /contacts/{id}` - Contact detail view
- `GET /contacts/{id}/edit` - Contact edit form
- `PUT /contacts/{id}` - Update contact
- `DELETE /contacts/{id}` - Delete contact
- `POST /contacts/{id}/duplicate` - Duplicate contact

### Notes
- `POST /contacts/{id}/notes` - Create note
- `PUT /notes/{id}` - Update note
- `DELETE /notes/{id}` - Delete note

### Meta Fields
- `POST /contacts/{id}/meta` - Add custom field
- `DELETE /meta/{id}` - Remove custom field

## Security Features

- **Organization Isolation**: Strict data scoping prevents cross-organization access
- **Role-Based Access**: Admin and Member roles with different permission levels
- **User Ownership**: Users can only manage their own notes
- **Input Validation**: Comprehensive form validation with custom rules
- **CSRF Protection**: Built-in Laravel CSRF protection
- **SQL Injection Prevention**: Eloquent ORM with parameterized queries

I followed every instruction.
