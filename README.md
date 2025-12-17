# Altar Server Recruitment Management System

> A comprehensive backend API system for managing altar server recruitment, tracking aspirants through multiple phases, and generating reports.

## ÌæØ Overview

This Laravel-based backend API manages the complete recruitment lifecycle for an altar server ministry, from aspirant registration through installation, with role-based access control and detailed tracking.

## ‚ú® Key Features

- **Role-Based Access Control** - President, Secretary, Auditor, and Officer roles
- **Batch Management** - Auto-generated yearly batches with status tracking
- **5-Phase Process** - Phase 1-4 plus Installment with sequential activation
- **Attendance Tracking** - Complete attendance management with audit trail
- **Duplicate Detection** - Smart detection and handling of duplicate aspirants
- **CSV Import** - Bulk import aspirants from CSV files
- **PDF Reports** - Generate and download batch reports
- **RESTful API** - 40+ well-documented endpoints

## Ì∫Ä Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Run migrations and seed database
php artisan migrate
php artisan db:seed

# 4. Start server
php artisan serve
```

## Ì≥ö Documentation

- [BACKEND_README.md](BACKEND_README.md) - Complete backend documentation
- [API_EXAMPLES.md](API_EXAMPLES.md) - Request/response examples
- [QUICK_START.md](QUICK_START.md) - Quick start guide
- [IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md) - Implementation details

## Ì¥ê Test Credentials

- **President:** president@asrecruitment.com / password
- **Secretary:** secretary@asrecruitment.com / password

## Ì¥ó API Base URL

`http://localhost:8000/api`

## Ì≥ù License

Proprietary - Altar Server Ministry

---

**Status:** ‚úÖ Production Ready | **Version:** 1.0.0
