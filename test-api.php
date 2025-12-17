<?php

/**
 * Simple API Test Script
 *
 * This script tests the basic functionality of the Altar Server Recruitment API
 * Run with: php test-api.php
 */

$baseUrl = 'http://localhost:8000/api';
$token = null;

function makeRequest($method, $endpoint, $data = null, $token = null) {
    global $baseUrl;

    $ch = curl_init($baseUrl . $endpoint);

    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    /** @phpstan-ignore-next-line */
    curl_close($ch);

    return [
        'status' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

echo "====================================\n";
echo "API Testing Script\n";
echo "====================================\n\n";

// Test 1: Login as President
echo "Test 1: Login as President\n";
$response = makeRequest('POST', '/login', [
    'email' => 'president@asrecruitment.com',
    'password' => 'password'
]);

if ($response['status'] === 200) {
    echo "✓ Login successful\n";
    $token = $response['body']['token'] ?? null;
    echo "  Token: " . substr($token, 0, 20) . "...\n";
} else {
    echo "✗ Login failed (Status: {$response['status']})\n";
    exit(1);
}

echo "\n";

// Test 2: Get Dashboard Stats
echo "Test 2: Get Dashboard Stats\n";
$response = makeRequest('GET', '/dashboard', null, $token);

if ($response['status'] === 200) {
    echo "✓ Dashboard retrieved successfully\n";
    echo "  Total Batches: " . ($response['body']['total_batches'] ?? 0) . "\n";
    echo "  Total Aspirants: " . ($response['body']['total_aspirants'] ?? 0) . "\n";
} else {
    echo "✗ Dashboard failed (Status: {$response['status']})\n";
}

echo "\n";

// Test 3: Get Zones
echo "Test 3: Get Zones\n";
$response = makeRequest('GET', '/zones', null, $token);

if ($response['status'] === 200) {
    echo "✓ Zones retrieved successfully\n";
    echo "  Total Zones: " . count($response['body']) . "\n";
} else {
    echo "✗ Zones failed (Status: {$response['status']})\n";
}

echo "\n";

// Test 4: Get Chapels
echo "Test 4: Get Chapels\n";
$response = makeRequest('GET', '/chapels', null, $token);

if ($response['status'] === 200) {
    echo "✓ Chapels retrieved successfully\n";
    echo "  Total Chapels: " . count($response['body']) . "\n";
} else {
    echo "✗ Chapels failed (Status: {$response['status']})\n";
}

echo "\n";

// Test 5: Create Batch
echo "Test 5: Create Batch\n";
$response = makeRequest('POST', '/batches', [], $token);

if ($response['status'] === 201) {
    echo "✓ Batch created successfully\n";
    $batchId = $response['body']['id'] ?? null;
    echo "  Batch ID: $batchId\n";
    echo "  Batch Name: " . ($response['body']['name'] ?? 'N/A') . "\n";
    echo "  Phases Created: " . count($response['body']['phases'] ?? []) . "\n";
} else {
    echo "✗ Batch creation failed (Status: {$response['status']})\n";
}

echo "\n";

// Test 6: Get Profile
echo "Test 6: Get Profile\n";
$response = makeRequest('GET', '/profile', null, $token);

if ($response['status'] === 200) {
    echo "✓ Profile retrieved successfully\n";
    echo "  Username: " . ($response['body']['username'] ?? 'N/A') . "\n";
    echo "  Role: " . ($response['body']['role'] ?? 'N/A') . "\n";
} else {
    echo "✗ Profile failed (Status: {$response['status']})\n";
}

echo "\n";

// Test 7: Logout
echo "Test 7: Logout\n";
$response = makeRequest('POST', '/logout', [], $token);

if ($response['status'] === 200) {
    echo "✓ Logout successful\n";
} else {
    echo "✗ Logout failed (Status: {$response['status']})\n";
}

echo "\n====================================\n";
echo "API Testing Complete!\n";
echo "====================================\n\n";

echo "Note: Start the Laravel server with 'php artisan serve' before running this test.\n";
