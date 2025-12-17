# API Documentation - Request/Response Examples

## Authentication

### Register
```http
POST /api/register
Content-Type: application/json

{
  "username": "officer1",
  "email": "officer1@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "Officer"
}
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "username": "officer1",
    "email": "officer1@example.com",
    "role": "Officer",
    "profile_picture": null
  },
  "token": "1|abcd1234..."
}
```

### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "president@asrecruitment.com",
  "password": "password"
}
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "username": "president",
    "email": "president@asrecruitment.com",
    "role": "President"
  },
  "token": "2|xyz9876..."
}
```

## Batches (Recruitment)

### Create New Batch
```http
POST /api/batches
Authorization: Bearer {token}
```

**Response:**
```json
{
  "id": 1,
  "name": "Batch 2025",
  "status": "draft",
  "created_by": 1,
  "phases": [
    {"id": 1, "phase_number": 1, "name": "Phase 1", "status": "pending"},
    {"id": 2, "phase_number": 2, "name": "Phase 2", "status": "pending"},
    {"id": 3, "phase_number": 3, "name": "Phase 3", "status": "pending"},
    {"id": 4, "phase_number": 4, "name": "Phase 4", "status": "pending"},
    {"id": 5, "phase_number": 5, "name": "Installment", "status": "pending"}
  ]
}
```

### Activate Batch (President Only)
```http
POST /api/batches/1/activate
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Batch activated successfully",
  "batch": {
    "id": 1,
    "name": "Batch 2025",
    "status": "active",
    "activated_at": "2025-12-03T10:30:00.000000Z"
  }
}
```

### Get Active Batch
```http
GET /api/batches/active
Authorization: Bearer {token}
```

**Response:**
```json
{
  "id": 1,
  "name": "Batch 2025",
  "status": "active",
  "phases": [...],
  "aspirants": [...]
}
```

## Aspirants

### Create Aspirant
```http
POST /api/aspirants
Authorization: Bearer {token}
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

**Response:**
```json
{
  "id": 1,
  "aspirant_id": "ASP-AB12CD34",
  "first_name": "John",
  "last_name": "Doe",
  "contact_number": "09123456789",
  "birthdate": "2005-05-15",
  "zone_id": 1,
  "chapel_id": 1,
  "batch_id": 1,
  "added_by": 1,
  "is_installed": false
}
```

### Get Aspirants with Filters
```http
GET /api/aspirants?batch_id=1&zone_id=2&search=John
Authorization: Bearer {token}
```

**Query Parameters:**
- `batch_id` - Filter by batch
- `zone_id` - Filter by zone
- `chapel_id` - Filter by chapel
- `is_installed` - Filter by installation status (true/false)
- `search` - Search by name or aspirant ID

### Import CSV
```http
POST /api/aspirants/import-csv
Authorization: Bearer {token}
Content-Type: multipart/form-data

file: [CSV file]
```

**Response:**
```json
{
  "message": "CSV import completed",
  "imported": 45,
  "errors": []
}
```

### Update Aspirant
```http
PUT /api/aspirants/1
Authorization: Bearer {token}
Content-Type: application/json

{
  "first_name": "John Paul",
  "contact_number": "09187654321"
}
```

### Delete Aspirant
```http
DELETE /api/aspirants/1
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Aspirant deleted successfully"
}
```

## Phases

### Activate Phase (President Only)
```http
POST /api/phases/1/activate
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Phase activated successfully",
  "phase": {
    "id": 1,
    "batch_id": 1,
    "phase_number": 1,
    "name": "Phase 1",
    "status": "active",
    "activated_by": 1,
    "activated_at": "2025-12-03T11:00:00.000000Z"
  }
}
```

### Complete Phase (President Only)
```http
POST /api/phases/1/complete
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Phase completed successfully",
  "phase": {
    "id": 1,
    "status": "completed",
    "completed_at": "2025-12-03T14:30:00.000000Z"
  }
}
```

### Reset Phase Attendance (President Only)
```http
POST /api/phases/1/reset-attendance
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Phase attendance reset successfully"
}
```

## Attendance

### Get Phase Attendance
```http
GET /api/phases/1/attendance
Authorization: Bearer {token}
```

**Response:**
```json
{
  "attendance": [
    {
      "id": 1,
      "aspirant_id": 1,
      "phase_id": 1,
      "status": "present",
      "marked_by": 2,
      "marked_at": "2025-12-03T11:30:00.000000Z",
      "aspirant": {
        "id": 1,
        "aspirant_id": "ASP-AB12CD34",
        "full_name": "John Doe",
        "zone": {"zone_number": 1},
        "chapel": {"name": "St. Christopher Parish"}
      }
    }
  ],
  "summary": {
    "total": 50,
    "present": 45,
    "absent": 3,
    "unmarked": 2,
    "percentage_present": 90.0
  }
}
```

### Mark Single Attendance
```http
POST /api/attendance/mark
Authorization: Bearer {token}
Content-Type: application/json

{
  "aspirant_id": 1,
  "phase_id": 1,
  "status": "present"
}
```

**Response:**
```json
{
  "message": "Attendance marked successfully",
  "attendance": {
    "id": 1,
    "aspirant_id": 1,
    "phase_id": 1,
    "status": "present",
    "marked_by": 2,
    "marked_at": "2025-12-03T11:30:00.000000Z"
  }
}
```

### Bulk Mark Attendance
```http
POST /api/attendance/bulk-mark
Authorization: Bearer {token}
Content-Type: application/json

{
  "attendances": [
    {"aspirant_id": 1, "phase_id": 1, "status": "present"},
    {"aspirant_id": 2, "phase_id": 1, "status": "present"},
    {"aspirant_id": 3, "phase_id": 1, "status": "absent"}
  ]
}
```

**Response:**
```json
{
  "message": "Bulk attendance marked successfully",
  "updated_count": 3
}
```

## Dashboard

### Get Dashboard Stats
```http
GET /api/dashboard
Authorization: Bearer {token}
```

**Response:**
```json
{
  "total_batches": 5,
  "total_aspirants": 250,
  "installed_aspirants": 180,
  "active_batch": {
    "id": 1,
    "name": "Batch 2025",
    "total_aspirants": 50,
    "active_phase": {
      "id": 2,
      "phase_number": 2,
      "name": "Phase 2",
      "status": "active"
    }
  }
}
```

### Get Analytics
```http
GET /api/dashboard/analytics?batch_id=1
Authorization: Bearer {token}
```

**Response:**
```json
[
  {
    "batch_id": 1,
    "batch_name": "Batch 2025",
    "status": "active",
    "total_aspirants": 50,
    "installed_count": 0,
    "phases_completed": 1,
    "created_at": "2025-01-15T08:00:00.000000Z",
    "completed_at": null
  }
]
```

## Reports

### Get Batches with Installed Counts
```http
GET /api/reports/batches
Authorization: Bearer {token}
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Batch 2024",
    "status": "completed",
    "total_aspirants": 45,
    "installed_count": 40,
    "created_at": "2024-01-15T08:00:00.000000Z",
    "completed_at": "2024-06-30T18:00:00.000000Z"
  }
]
```

### Get Installed Aspirants by Batch
```http
GET /api/reports/batches/1/aspirants
Authorization: Bearer {token}
```

**Response:**
```json
{
  "batch": {
    "id": 1,
    "name": "Batch 2024"
  },
  "aspirants": [...],
  "total_installed": 40
}
```

### Download Batch Report PDF
```http
GET /api/reports/batches/1/download
Authorization: Bearer {token}
```

**Response:** PDF file download

## Profile

### Get Profile
```http
GET /api/profile
Authorization: Bearer {token}
```

**Response:**
```json
{
  "id": 1,
  "username": "president",
  "email": "president@asrecruitment.com",
  "role": "President",
  "profile_picture": "/storage/profile_pictures/abc.jpg",
  "aspirants_added": [...]
}
```

### Update Profile
```http
PUT /api/profile
Authorization: Bearer {token}
Content-Type: application/json

{
  "username": "new_username",
  "email": "newemail@example.com"
}
```

### Update Profile Picture
```http
POST /api/profile/picture
Authorization: Bearer {token}
Content-Type: multipart/form-data

profile_picture: [image file]
```

**Response:**
```json
{
  "message": "Profile picture updated successfully",
  "profile_picture_url": "/storage/profile_pictures/xyz.jpg"
}
```

### Update Password
```http
PUT /api/profile/password
Authorization: Bearer {token}
Content-Type: application/json

{
  "current_password": "oldpassword",
  "password": "newpassword",
  "password_confirmation": "newpassword"
}
```

**Response:**
```json
{
  "message": "Password updated successfully"
}
```

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "Only the President can activate a batch"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### 404 Not Found
```json
{
  "message": "No active batch found"
}
```

### 409 Conflict (Duplicate)
```json
{
  "message": "Duplicate aspirant found",
  "duplicate": {...},
  "action_required": true
}
```
