# Law Firm Management System

A comprehensive law firm management system built with Laravel (Backend API) and Blade views (Frontend), designed to be easily migrated to React in the future.

## Features

### Phase 1 (Completed)
- ✅ Authentication & User Management (Login, Register, Profile)
- ✅ Contacts Management (People & Companies)
- ✅ Matters/Case Management
- ✅ Tasks Management
- ✅ Calendar & Events
- ✅ Activities (Time & Expense Tracking)
- ✅ Billing & Invoicing
- ✅ Dashboard with KPIs
- ✅ Role-Based Access Control (Admin, Lawyer, Staff)

## Technology Stack

- **Backend**: Laravel 12.x
- **Database**: MySQL
- **Authentication**: Laravel Sanctum
- **Frontend**: Blade Templates (API-driven, ready for React migration)
- **JavaScript**: Alpine.js + Fetch API

## Installation

1. **Clone the repository**
   ```bash
   cd D:\laravel-project\lawfirm
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   - Copy `.env.example` to `.env` (if not exists)
   - Update database credentials in `.env`:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=lawfirm
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed initial data (Admin, Lawyer, Staff users)**
   ```bash
   php artisan db:seed --class=AdminUserSeeder
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## Default Login Credentials

After seeding, you can login with:

- **Admin**: 
  - Email: `admin@lawfirm.com`
  - Password: `password`

- **Lawyer**: 
  - Email: `lawyer@lawfirm.com`
  - Password: `password`

- **Staff**: 
  - Email: `staff@lawfirm.com`
  - Password: `password`

## API Structure

All API endpoints are prefixed with `/api` and require Sanctum authentication (except login).

### Authentication
- `POST /api/auth/login` - Login
- `POST /api/auth/logout` - Logout
- `POST /api/auth/register` - Register (Admin only)
- `GET /api/auth/user` - Get current user
- `PUT /api/auth/profile` - Update profile
- `PUT /api/auth/password` - Change password

### Resources
- `/api/contacts` - Contacts CRUD
- `/api/matters` - Matters CRUD
- `/api/tasks` - Tasks CRUD
- `/api/calendar/events` - Calendar events CRUD
- `/api/activities` - Activities CRUD
- `/api/bills` - Bills CRUD
- `/api/users` - Users list
- `/api/dashboard` - Dashboard data

## Architecture

### API-First Design
- All Blade views consume APIs via JavaScript (`public/js/api.js`)
- Same APIs will work for React frontend without changes
- Standardized JSON responses

### Database Structure
- **users** - User accounts with roles
- **contacts** - Clients (people & companies)
- **matters** - Legal cases/matters
- **tasks** - Task management
- **calendar_events** - Calendar events
- **activities** - Time & expense entries
- **bills** - Invoices/bills
- **bill_items** - Bill line items
- **accounts** - Firm bank accounts
- **transactions** - Financial transactions
- **audit_logs** - Activity logs

## Future Migration to React

The system is designed for easy React migration:

1. **APIs are ready** - All endpoints return JSON
2. **CORS configured** - Ready for React dev server (localhost:3000, localhost:5173)
3. **Token-based auth** - Sanctum tokens work with React
4. **API helper** - JavaScript API client can be reused

To migrate:
1. Create React app
2. Copy `public/js/api.js` to React project
3. Replace Blade views with React components
4. Use same API endpoints

## Project Structure

```
lawfirm/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/          # API Controllers
│   ├── Models/               # Eloquent Models
│   └── Http/
│       └── Middleware/       # RBAC Middleware
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── routes/
│   ├── api.php               # API routes
│   └── web.php               # Web routes (Blade views)
├── resources/
│   └── views/                # Blade templates
│       ├── layouts/          # Layout files
│       ├── auth/             # Auth views
│       ├── contacts/         # Contact views
│       ├── matters/          # Matter views
│       ├── tasks/            # Task views
│       ├── calendar/         # Calendar views
│       ├── activities/       # Activity views
│       └── bills/            # Bill views
└── public/
    └── js/
        └── api.js            # API helper (reusable for React)
```

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
php artisan pint
```

## License

This project is proprietary software.

## Support

For issues or questions, please contact the development team.
