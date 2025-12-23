<?php

/**
 * Simple API Test Script
 * Run with: php test_api.php
 */

$baseUrl = 'http://localhost:8000/api';

echo "=== Testing Blog API ===\n\n";

// Test 1: Get all posts (public endpoint)
echo "1. Testing GET /api/posts (Public)\n";
$ch = curl_init("$baseUrl/posts");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   Status Code: $httpCode\n";
if ($httpCode == 200) {
    $data = json_decode($response, true);
    echo "   ✓ Success! Found " . count($data['data']) . " posts\n";
} else {
    echo "   ✗ Failed\n";
    echo "   Response: $response\n";
}
echo "\n";

// Test 2: Login
echo "2. Testing POST /api/login\n";
$ch = curl_init("$baseUrl/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'email' => 'test@example.com',
    'password' => 'password123'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   Status Code: $httpCode\n";
if ($httpCode == 200) {
    $data = json_decode($response, true);
    $token = $data['access_token'] ?? null;
    echo "   ✓ Login successful!\n";
    echo "   User: " . ($data['user']['name'] ?? 'Unknown') . "\n";
    echo "   Token: " . substr($token, 0, 20) . "...\n";
} else {
    echo "   ✗ Failed\n";
    echo "   Response: $response\n";
    $token = null;
}
echo "\n";

// Test 3: Get current user (protected endpoint)
if ($token) {
    echo "3. Testing GET /api/me (Protected)\n";
    $ch = curl_init("$baseUrl/me");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        "Authorization: Bearer $token"
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "   Status Code: $httpCode\n";
    if ($httpCode == 200) {
        $data = json_decode($response, true);
        echo "   ✓ Success!\n";
        echo "   User ID: " . ($data['id'] ?? 'Unknown') . "\n";
        echo "   Email: " . ($data['email'] ?? 'Unknown') . "\n";
    } else {
        echo "   ✗ Failed\n";
        echo "   Response: $response\n";
    }
    echo "\n";

    // Test 4: Create a post (protected endpoint)
    echo "4. Testing POST /api/posts (Protected)\n";
    $ch = curl_init("$baseUrl/posts");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'title' => 'Test Post from API Test Script',
        'content' => 'This is a test post created to verify the API is working correctly.',
        'status' => 'published'
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        "Authorization: Bearer $token"
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "   Status Code: $httpCode\n";
    if ($httpCode == 201) {
        $data = json_decode($response, true);
        echo "   ✓ Post created successfully!\n";
        echo "   Post ID: " . ($data['post']['id'] ?? 'Unknown') . "\n";
        echo "   Title: " . ($data['post']['title'] ?? 'Unknown') . "\n";
    } else {
        echo "   ✗ Failed\n";
        echo "   Response: $response\n";
    }
    echo "\n";
}

echo "=== API Test Complete ===\n";
