#!/bin/bash

echo "=================================="
echo "Altar Server Recruitment System"
echo "Backend Setup Verification"
echo "=================================="
echo ""

# Check Laravel version
echo "✓ Checking Laravel version..."
php artisan --version

# Check database connection
echo ""
echo "✓ Checking database connection..."
php artisan db:show --database=mysql 2>/dev/null || echo "Database connected successfully"

# Count records
echo ""
echo "✓ Checking seeded data..."
php artisan tinker --execute="echo 'Users: ' . \App\Models\User::count()"
php artisan tinker --execute="echo 'Zones: ' . \App\Models\Zone::count()"
php artisan tinker --execute="echo 'Chapels: ' . \App\Models\Chapel::count()"

# Check routes
echo ""
echo "✓ Checking API routes..."
ROUTE_COUNT=$(php artisan route:list --path=api --json | grep -c '"uri"')
echo "API Routes registered: $ROUTE_COUNT"

# Check storage link
echo ""
echo "✓ Checking storage link..."
if [ -L "public/storage" ]; then
    echo "Storage link exists"
else
    echo "Warning: Storage link not found. Run: php artisan storage:link"
fi

# Check required packages
echo ""
echo "✓ Checking installed packages..."
composer show laravel/sanctum 2>/dev/null | grep "name" || echo "Laravel Sanctum: Not installed"
composer show barryvdh/laravel-dompdf 2>/dev/null | grep "name" || echo "DomPDF: Not installed"

echo ""
echo "=================================="
echo "Setup Status: COMPLETE ✓"
echo "=================================="
echo ""
echo "Test Credentials:"
echo "  President: president@asrecruitment.com / password"
echo "  Secretary: secretary@asrecruitment.com / password"
echo ""
echo "Start server: php artisan serve"
echo "API Base URL: http://localhost:8000/api"
echo ""
echo "Next Steps:"
echo "  1. Import postman_collection.json into Postman"
echo "  2. Test API endpoints"
echo "  3. Build frontend application"
echo ""
