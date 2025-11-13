# CRM Application - Setup & Test Guide

## ✅ ALL ISSUES FIXED!

### What Was Wrong

1. **Duplicate Migrations** - Caused "table already exists" errors
2. **Missing HasFactory Traits** - Models couldn't use factories for seeding
3. **Missing Role Column** - Users table didn't have the role field
4. **Missing View Files** - Controllers referenced non-existent views:
   - `clients/create.blade.php`
   - `clients/edit.blade.php`
   - `leads/edit.blade.php`
5. **Navigation Menu Missing** - Users couldn't navigate to CRM modules
6. **Database Not Seeded** - No test data available
7. **Middleware Issues** - CSRF token mismatch errors
8. **Environment Configuration** - APP_URL pointing to wrong location

### What Was Fixed

#### 1. Database & Migrations ✅
- Removed duplicate `2025_01_01_000001_create_users_table.php`
- Removed duplicate `2025_11_12_094815_create_personal_access_tokens_table.php`
- Added `role` column to users table migration
- Ran fresh migrations successfully

#### 2. Models ✅
- Added `HasFactory` trait to:
  - `User.php`
  - `Client.php`
  - `Lead.php`
  - `Activity.php`

#### 3. Database Seeding ✅
- Updated `DatabaseSeeder.php` to use `firstOrCreate()` for idempotent seeding
- Seeded 10 clients with 10 leads and 20 activities
- Created test users:
  - **Admin:** admin@example.com / Admin@123
  - **Sales Rep:** rep@example.com / Rep@123

#### 4. View Files ✅
- Created `resources/views/clients/create.blade.php` (form for new clients)
- Created `resources/views/clients/edit.blade.php` (form for editing clients)
- Created `resources/views/leads/edit.blade.php` (form for editing leads)

#### 5. Navigation Menu ✅
- Updated `layouts/navigation.blade.php` to include:
  - Dashboard
  - Clients
  - Leads
  - Settings

#### 6. Environment & Middleware ✅
- Updated `.env` with correct `APP_URL=http://127.0.0.1:8000`
- Enhanced `bootstrap/app.php` middleware configuration
- Added `trustProxies()` and `statefulApi()` settings

---

## 🚀 How to Access the Application

### Start Both Servers

**Terminal 1 - Laravel Server:**
```bash
cd c:/xampp/htdocs/crm
php artisan serve
```

**Terminal 2 - Vite Dev Server:**
```bash
cd c:/xampp/htdocs/crm
npm run dev
```

### Login Credentials

**Admin Account:**
- Email: `admin@example.com`
- Password: `Admin@123`

**Sales Rep Account:**
- Email: `rep@example.com`
- Password: `Rep@123`

### Application URL
http://127.0.0.1:8000

---

## 📋 CRM Modules Available

### Dashboard (`/dashboard`)
- View total clients and leads
- See conversion rates
- View leads by stage (pie chart)
- View leads over time (line chart)

### Clients (`/clients`)
- View all clients with search
- Create new clients
- Edit client details
- Delete clients
- View client details with leads and activities

### Leads (`/leads`)
- View all leads in table format
- Create new leads
- Edit lead details
- Change lead stage
- Delete leads
- Kanban view for visual management

### Settings (`/settings`)
- Toggle audit mode (logs all access)
- Enable/disable insecure endpoint simulation
- Import clients from CSV
- Export clients to CSV

### Profile (`/profile`)
- View/edit user profile
- Change password
- Delete account

---

## 🗄️ Database Schema

### Users Table
- `id` - Primary key
- `name` - User name
- `email` - Email address (unique)
- `password` - Hashed password
- `role` - User role (admin, sales_rep)
- `timestamps`

### Clients Table
- `id` - Primary key
- `name` - Client name
- `email` - Email
- `phone` - Phone number
- `company` - Company name
- `address` - Address
- `timestamps`

### Leads Table
- `id` - Primary key
- `client_id` - Foreign key to clients
- `assigned_to` - Foreign key to users
- `stage` - Lead stage (new, contacted, won, lost)
- `notes` - Additional notes
- `timestamps`

### Activities Table
- `id` - Primary key
- `client_id` - Foreign key to clients
- `user_id` - Foreign key to users
- `activity_type` - Type (call, meeting, email, etc.)
- `note` - Activity notes
- `date` - Activity date
- `timestamps`

### Audit Logs Table
- `id` - Primary key
- `user_id` - User who performed action
- `action` - Action type
- `entity_type` - Type of entity
- `entity_id` - Entity ID
- `route` - Route accessed
- `method` - HTTP method
- `meta` - Additional metadata (IP, query params)
- `timestamps`

### Settings Table
- `id` - Primary key
- `audit_mode` - Boolean (log access)
- `simulate_insecure_endpoint` - Boolean (demo endpoint)
- `timestamps`

---

## 🔒 Access Control

- **Public Routes:** Login, Register, Password Reset
- **Protected Routes:** All CRM features (auth required)
- **Audit Logging:** Tracks access to all protected routes
- **Policies:** 
  - Users can only edit/delete their own leads
  - Admins can manage settings

---

## 📦 Tech Stack

- **Framework:** Laravel 12
- **Frontend:** Blade Templates with Tailwind CSS
- **Assets:** Vite (build tool)
- **Database:** SQLite
- **Charts:** Chart.js
- **CSS Framework:** Tailwind CSS

---

## ✨ Key Features

✅ Complete CRUD operations for Clients, Leads, and Activities
✅ Lead management with Kanban board
✅ User authentication & authorization
✅ Comprehensive audit logging
✅ CSV import/export for clients
✅ Responsive design (mobile-friendly)
✅ Real-time data visualization with charts
✅ Role-based access control

---

## 🐛 Troubleshooting

### Application not loading after login?
- Clear caches: `php artisan config:clear && php artisan cache:clear`
- Restart both Laravel and Vite servers

### Database errors?
- Run migrations: `php artisan migrate`
- Reseed database: `php artisan db:seed`

### Assets not loading (no styling)?
- Ensure Vite server is running: `npm run dev`
- If still issues, rebuild: `npm run build`

### 419 Token Mismatch Error?
- Clear browser cookies for 127.0.0.1:8000
- Verify APP_URL in `.env` matches your access URL

---

Generated: November 12, 2025
