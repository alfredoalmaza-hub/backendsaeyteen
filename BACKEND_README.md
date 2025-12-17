# Altar Server Recruitment System - Backend API

## Overview
This is the backend API for the Altar Server Recruitment Management System built with Laravel 12. It manages the recruitment process, aspirant tracking, attendance, and reporting for an altar server ministry.

## Features

### 1. **User Authentication & Authorization**
- Role-based access control (President, Secretary, Auditor, Officer)
- JWT authentication using Laravel Sanctum
- President-only actions for critical operations

### 2. **Recruitment Management (Batches)**
- Auto-generated batch names (e.g., "Batch 2025")
- Only one active recruitment at a time
- President can create, activate, and delete batches
- Track recruitment status: draft, active, completed

### 3. **Aspirant Management**
- Auto-generated unique aspirant IDs
- Manual and CSV bulk import
- Duplicate detection and handling
- Track who added each aspirant
- Edit and delete aspirant information
- Filter by zone, chapel, batch, installation status

### 4. **Phase Management**
- 5 phases total: Phase 1, Phase 2, Phase 3, Phase 4, and Installment
- Sequential activation (Phase 2 requires Phase 1 completion, etc.)
- President-only phase activation/completion
- Reset attendance for a phase
- Reactivate phases if next phase hasn't started

### 5. **Attendance Tracking**
- Mark aspirants as Present or Absent
- Track who marked attendance and when
- Bulk attendance marking
- Attendance summary statistics
- Automatic absence marking for late-added aspirants (Phase 1 only)

### 6. **Reports & Analytics**
- Dashboard statistics
- Recruitment analytics
- Batch-wise installed aspirants
- PDF report generation
- Filter and search capabilities

### 7. **Profile Management**
- Update username and password
- Upload profile picture
- View aspirants added by the user

## Database Schema

### Tables
1. **users** - Officers/administrators
2. **zones** - 6 predefined zones
3. **chapels** - Chapels associated with zones
4. **batches** - Recruitment batches
5. **aspirants** - Aspirant information
6. **phases** - 5 phases per batch
7. **attendances** - Attendance records

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/PostgreSQL
- Laravel 12

### Setup Steps

1. **Install Dependencies**
```bash
composer install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Configuration**
Update `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asrecruitment
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Seed Database**
```bash
php artisan db:seed
```

This will create:
- 6 zones
- Sample chapels for each zone
- Test users (president and secretary)

6. **Install Additional Packages**
```bash
composer require laravel/sanctum barryvdh/laravel-dompdf
```

7. **Create Storage Link**
```bash
php artisan storage:link
```

8. **Start Development Server**
```bash
php artisan serve
```

API will be available at: `http://localhost:8000/api`

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login
- `POST /api/logout` - Logout (authenticated)
- `GET /api/me` - Get current user (authenticated)

### Dashboard
- `GET /api/dashboard` - Dashboard statistics
- `GET /api/dashboard/analytics` - Recruitment analytics

### Batches (Recruitment)
- `GET /api/batches` - List all batches
- `GET /api/batches/active` - Get active batch
- `POST /api/batches` - Create new batch
- `GET /api/batches/{id}` - Get batch details
- `POST /api/batches/{id}/activate` - Activate batch (President only)
- `POST /api/batches/{id}/complete` - Complete batch (President only)
- `DELETE /api/batches/{id}` - Delete batch (President only)

### Aspirants
- `GET /api/aspirants` - List aspirants (with filters)
- `POST /api/aspirants` - Create aspirant
- `POST /api/aspirants/import-csv` - Import from CSV
- `GET /api/aspirants/{id}` - Get aspirant details
- `PUT /api/aspirants/{id}` - Update aspirant
- `DELETE /api/aspirants/{id}` - Delete aspirant
- `POST /api/aspirants/handle-duplicate` - Handle duplicate

### Zones & Chapels
- `GET /api/zones` - List all zones
- `GET /api/chapels` - List chapels (filter by zone_id)

### Phases
- `POST /api/phases/{id}/activate` - Activate phase (President only)
- `POST /api/phases/{id}/complete` - Complete phase (President only)
- `POST /api/phases/{id}/reset-attendance` - Reset attendance (President only)
- `POST /api/phases/{id}/reactivate` - Reactivate phase (President only)

### Attendance
- `GET /api/phases/{id}/attendance` - Get phase attendance
- `POST /api/attendance/mark` - Mark single attendance
- `POST /api/attendance/bulk-mark` - Bulk mark attendance

### Reports
- `GET /api/reports/batches` - List batches with installed counts
- `GET /api/reports/batches/{id}/aspirants` - Get installed aspirants
- `GET /api/reports/batches/{id}/download` - Download PDF report

### Profile
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update profile
- `POST /api/profile/picture` - Update profile picture
- `PUT /api/profile/password` - Change password

## Business Rules

### Adding Aspirants
- Can only add aspirants when there's an active batch
- After Phase 2 is activated, no more aspirants can be added
- Aspirants added after Phase 1 activation are marked "Absent" for Phase 1
- Duplicate detection based on First Name + Last Name

### Phase Activation
- Only President can activate phases
- Phases must be activated sequentially
- Phase 1 requires batch to be active
- Phase 2-5 require previous phase to be completed
- Attendance records are auto-created when phase is activated

### Phase Completion
- Only President can complete phases
- All aspirants must be marked (Present or Absent) before completion
- Completed phases can be reactivated if next phase hasn't started

### Batch Completion
- Only President can complete batches
- Aspirants marked "Present" in Installment phase are marked as "Installed"
- Completed batches become historical records

## Default Test Credentials

After seeding:

**President:**
- Email: `president@asrecruitment.com`
- Password: `password`

**Secretary:**
- Email: `secretary@asrecruitment.com`
- Password: `password`

## CSV Import Format

For bulk aspirant import, CSV should have these headers:
```
first_name,last_name,contact_number,birthdate,zone_id,chapel_id
```

Example:
```csv
first_name,last_name,contact_number,birthdate,zone_id,chapel_id
John,Doe,09123456789,2005-05-15,1,1
Jane,Smith,09187654321,2006-08-20,2,3
```

## File Structure

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           ├── AuthController.php
│           ├── DashboardController.php
│           ├── BatchController.php
│           ├── AspirantController.php
│           ├── PhaseController.php
│           ├── AttendanceController.php
│           ├── ReportController.php
│           └── ProfileController.php
├── Models/
│   ├── User.php
│   ├── Zone.php
│   ├── Chapel.php
│   ├── Batch.php
│   ├── Aspirant.php
│   ├── Phase.php
│   └── Attendance.php
└── Services/
    ├── AspirantService.php
    ├── BatchService.php
    ├── PhaseService.php
    ├── AttendanceService.php
    └── ReportService.php

database/
├── migrations/
├── seeders/
│   ├── ZoneSeeder.php
│   ├── ChapelSeeder.php
│   └── DatabaseSeeder.php
└── factories/

routes/
└── api.php
```

## Technology Stack
- **Framework:** Laravel 12
- **Authentication:** Laravel Sanctum
- **PDF Generation:** DomPDF
- **Database:** MySQL/PostgreSQL
- **PHP Version:** 8.2+

## Next Steps (Frontend)
The frontend application will consume these API endpoints. Recommended technologies:
- Vue.js / React / Angular
- Tailwind CSS / Bootstrap
- Axios for API calls
- State management (Vuex/Pinia, Redux, etc.)

## Support
For issues or questions, please contact the development team.

## License
Proprietary - Altar Server Ministry
