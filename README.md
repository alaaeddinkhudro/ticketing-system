# Ticket System

A Laravel-based multi-database ticket management system with department-specific storage and admin dashboard.

## Features

- ✅ **Multi-Database Architecture** - Each department has its own dedicated database
- ✅ **UUID Primary Keys** - Prevents ID conflicts across multiple databases
- ✅ **Robust Error Handling** - Automatic fallback to master database if department database fails
- ✅ **Admin Dashboard** - DataTables-powered interface for ticket management
- ✅ **Rich Text Notes** - Trix editor integration for detailed ticket notes
- ✅ **Department Enum** - Type-safe department management
- ✅ **Repository Pattern** - Clean architecture with service and repository layers
- ✅ **Form Request Validation** - Secure input validation

## System Requirements

- PHP 8.1+
- Composer
- Node.js & NPM
- MySQL 8.0+

## Installation

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Setup

Copy `.env.example` to `.env` and configure your database connections:

```env
# Main Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticket_system
DB_USERNAME=root
DB_PASSWORD=

# Department Databases
TECHNICAL_DB_HOST=127.0.0.1
TECHNICAL_DB_PORT=3306
TECHNICAL_DB_DATABASE=technical_db
TECHNICAL_DB_USERNAME=root
TECHNICAL_DB_PASSWORD=

ACCOUNT_DB_HOST=127.0.0.1
ACCOUNT_DB_PORT=3306
ACCOUNT_DB_DATABASE=account_db
ACCOUNT_DB_USERNAME=root
ACCOUNT_DB_PASSWORD=

PRODUCT_DB_HOST=127.0.0.1
PRODUCT_DB_PORT=3306
PRODUCT_DB_DATABASE=product_db
PRODUCT_DB_USERNAME=root
PRODUCT_DB_PASSWORD=

GENERAL_DB_HOST=127.0.0.1
GENERAL_DB_PORT=3306
GENERAL_DB_DATABASE=general_db
GENERAL_DB_USERNAME=root
GENERAL_DB_PASSWORD=

FEEDBACK_DB_HOST=127.0.0.1
FEEDBACK_DB_PORT=3306
FEEDBACK_DB_DATABASE=feedback_db
FEEDBACK_DB_USERNAME=root
FEEDBACK_DB_PASSWORD=
```

### 3. Database Migration

Run migrations for all databases:

```bash
php artisan migrate
php artisan migrate --database=technical
php artisan migrate --database=account
php artisan migrate --database=product
php artisan migrate --database=general
php artisan migrate --database=feedback
```

### 4. Seed Database

Create admin user and initial data:

```bash
php artisan db:seed
```

**Default Admin Credentials:**
- Email: `admin@baaboo.com`
- Password: `P@ssw0rd`

**Optional: Seed Technical Department with Dummy Tickets**

To populate the technical database with sample tickets for testing:

```bash
php artisan db:seed --class=TechnicalTicketsSeeder
```

This will create 8 sample tickets with various statuses, priorities, and notes.

### 5. Start Development Servers

```bash
# Terminal 1: Laravel Development Server
php artisan serve

# Terminal 2: Vite Asset Bundler
npm run dev
```

## Access Points

- **Public Ticket Form:** http://localhost:8000
- **Admin Login:** http://localhost:8000/admin/login
- **Admin Dashboard:** http://localhost:8000/admin/dashboard

## Architecture Overview

### Multi-Database Strategy

Each department has its own MySQL database for data isolation:
- `ticket_system` (Master) - Main database with fallback storage
- `technical_db` - Technical department tickets
- `account_db` - Account department tickets
- `product_db` - Product department tickets
- `general_db` - General inquiry tickets
- `feedback_db` - Feedback tickets

### Error Handling

When a department database is unavailable:
1. System attempts to store ticket in department-specific database
2. On failure, automatically stores in master database
3. Records error details and original department
4. Displays error notification in admin dashboard

### Key Design Decisions

**UUID Primary Keys**
- Prevents ID conflicts when working with multiple databases
- Ensures unique identifiers across all systems
- Uses `HasUuids` trait with UUID v7 for chronological ordering

**Repository Pattern**
- `TicketRepository` - Data access layer
- `TicketService` - Business logic layer
- `DashboardController` - Presentation layer

**Database Security**
- Credentials stored in `.env` file (never committed to version control)
- Database connections configured in `config/database.php`
- Supports different credentials per department database

## Adding New Departments

To add a new department, update these 3 files:

1. **`.env`** - Add database connection credentials
```env
NEWDEPT_DB_HOST=127.0.0.1
NEWDEPT_DB_DATABASE=newdept_db
NEWDEPT_DB_USERNAME=root
NEWDEPT_DB_PASSWORD=
```

2. **`config/database.php`** - Add connection configuration
```php
'newdept' => [
    'driver' => 'mysql',
    'host' => env('NEWDEPT_DB_HOST', '127.0.0.1'),
    'database' => env('NEWDEPT_DB_DATABASE', 'newdept_db'),
    'username' => env('NEWDEPT_DB_USERNAME', 'root'),
    'password' => env('NEWDEPT_DB_PASSWORD', ''),
    // ... other configs
],
```

3. **`app/Enums/DepartmentType.php`** - Add enum case
```php
case NEWDEPT = 'newdept';
```

## Tech Stack

- **Framework:** Laravel 12
- **Frontend:** Tailwind CSS v4.0.7, Vite
- **Database:** MySQL with multiple connections
- **Data Tables:** DataTables v2.3.5 (client-side)
- **Rich Text Editor:** Trix v2.0.8
- **Authentication:** Laravel built-in auth

## Project Structure

```
app/
├── Enums/
│   └── DepartmentType.php         # Department enum with helpers
├── Http/
│   ├── Controllers/
│   │   ├── AdminAuthController.php    # Admin login/logout
│   │   ├── DashboardController.php    # Admin dashboard & notes
│   │   └── TicketController.php       # Public ticket submission
│   └── Requests/
│       ├── LoginRequest.php           # Admin login validation
│       ├── StoreTicketRequest.php     # Ticket submission validation
│       └── UpdateTicketNoteRequest.php # Note update validation
├── Models/
│   ├── Ticket.php                 # Ticket model with UUID
│   └── User.php                   # Admin user model
├── Repositories/
│   └── TicketRepository.php       # Data access layer
└── Services/
    └── TicketService.php          # Business logic layer

database/
├── migrations/
│   ├── 2025_11_29_155738_create_tickets_table.php
│   ├── 2025_11_30_082909_update_id_column_in_tickets_table.php
│   └── 2025_12_01_000000_add_original_department_column_to_tickets_tables.php
└── seeders/
    ├── DatabaseSeeder.php         # Admin user seeder
    ├── DepartmentSeeder.php       # Department data
    └── TicketStatusSeeder.php     # Ticket statuses

resources/views/
├── admin/
│   ├── dashboard.blade.php        # Ticket list with DataTables
│   ├── login.blade.php            # Admin login form
│   └── ticket-notes.blade.php     # Ticket details & notes
├── layout/
│   └── master.blade.php           # Master layout
└── ticket_form.blade.php          # Public ticket submission
```

## License

This project is proprietary software developed for Baaboo.
