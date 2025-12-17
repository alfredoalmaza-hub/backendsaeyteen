# Quick Start Guide - Altar Server Recruitment System

## Initial Setup (First Time)

### 1. Run Migrations and Seeders
```bash
# Navigate to project directory
cd c:\laragon\www\asrecruitment

# Run migrations to create database tables
php artisan migrate

# Seed the database with zones, chapels, and test users
php artisan db:seed
```

### 2. Test API Connection
```bash
# Start the development server
php artisan serve

# API will be available at: http://localhost:8000/api
```

## Test Credentials

**President Account:**
- Email: `president@asrecruitment.com`
- Password: `password`
- Can: Create/activate/delete batches, activate/complete phases

**Secretary Account:**
- Email: `secretary@asrecruitment.com`
- Password: `password`
- Can: Add aspirants, mark attendance, view reports

## Quick Workflow Test

### Step 1: Login as President
```bash
POST http://localhost:8000/api/login
Content-Type: application/json

{
  "email": "president@asrecruitment.com",
  "password": "password"
}

# Copy the token from response
```

### Step 2: Create a New Batch
```bash
POST http://localhost:8000/api/batches
Authorization: Bearer {your_token}

# Response will include batch ID and 5 phases (all pending)
```

### Step 3: Activate the Batch
```bash
POST http://localhost:8000/api/batches/{batch_id}/activate
Authorization: Bearer {your_token}

# Batch status changes to "active"
```

### Step 4: Add Aspirants
```bash
POST http://localhost:8000/api/aspirants
Authorization: Bearer {your_token}
Content-Type: application/json

{
  "first_name": "John",
  "last_name": "Doe",
  "contact_number": "09123456789",
  "birthdate": "2005-05-15",
  "zone_id": 1,
  "chapel_id": 1
}
```

### Step 5: Activate Phase 1
```bash
POST http://localhost:8000/api/phases/{phase_1_id}/activate
Authorization: Bearer {your_token}

# This creates attendance records for all aspirants
```

### Step 6: Mark Attendance
```bash
POST http://localhost:8000/api/attendance/mark
Authorization: Bearer {your_token}
Content-Type: application/json

{
  "aspirant_id": 1,
  "phase_id": 1,
  "status": "present"
}
```

### Step 7: Complete Phase 1
```bash
# First, mark all aspirants (present or absent)
# Then complete the phase

POST http://localhost:8000/api/phases/{phase_1_id}/complete
Authorization: Bearer {your_token}
```

### Step 8: Continue with Other Phases
```bash
# Activate Phase 2 (only after Phase 1 is completed)
POST http://localhost:8000/api/phases/{phase_2_id}/activate

# Repeat marking attendance and completing for Phases 2, 3, 4
```

### Step 9: Complete Installment Phase
```bash
# Activate Installment (Phase 5)
POST http://localhost:8000/api/phases/{phase_5_id}/activate

# Mark attendance for installment
POST http://localhost:8000/api/attendance/mark
{
  "aspirant_id": 1,
  "phase_id": 5,
  "status": "present"
}

# Complete installment
POST http://localhost:8000/api/phases/{phase_5_id}/complete
```

### Step 10: Complete the Batch
```bash
POST http://localhost:8000/api/batches/{batch_id}/complete
Authorization: Bearer {your_token}

# All aspirants marked "present" in installment are now "installed"
```

### Step 11: Generate Report
```bash
# View installed aspirants
GET http://localhost:8000/api/reports/batches/{batch_id}/aspirants

# Download PDF report
GET http://localhost:8000/api/reports/batches/{batch_id}/download
```

## Using Postman

1. Import the `postman_collection.json` file into Postman
2. Set the `base_url` variable to `http://localhost:8000`
3. Login and copy the token
4. Set the `token` variable with your authentication token
5. Execute requests from the collection

## Common Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Fresh migration (WARNING: Deletes all data)
php artisan migrate:fresh --seed

# View routes
php artisan route:list

# Generate application key
php artisan key:generate

# Create storage link
php artisan storage:link
```

## Database Reset (For Testing)

```bash
# Drop all tables and re-run migrations with seeds
php artisan migrate:fresh --seed

# This will:
# - Delete all existing data
# - Recreate all tables
# - Add zones (1-6) and sample chapels
# - Create president and secretary test users
```

## Troubleshooting

### Issue: "SQLSTATE[HY000] [1045] Access denied"
**Solution:** Check your `.env` database credentials

### Issue: "Class 'Barryvdh\DomPDF\Facade\Pdf' not found"
**Solution:** Run `composer require barryvdh/laravel-dompdf`

### Issue: "Route [login] not defined"
**Solution:** Make sure `routes/api.php` is included in `bootstrap/app.php`

### Issue: "Unauthenticated"
**Solution:** Include the Bearer token in Authorization header

### Issue: "Only the President can..."
**Solution:** Make sure you're logged in as president for president-only actions

## Next Steps

1. **Test all endpoints** using Postman collection
2. **Add more chapels** to zones via database or seeder
3. **Create custom users** with different roles
4. **Test CSV import** with sample data
5. **Build the frontend** to consume these APIs

## Support

For detailed API documentation, see:
- `BACKEND_README.md` - Complete backend documentation
- `API_EXAMPLES.md` - Request/response examples
- `postman_collection.json` - Postman collection for testing
