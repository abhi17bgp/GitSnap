<?php
/**
 * Setup script for GitHub Profile Visualizer
 * Run this file in your browser to initialize the database
 */

require_once 'api/config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>GitHub Visualizer - Setup</title>
    <script src='https://cdn.tailwindcss.com'></script>
</head>
<body class='bg-gray-50 min-h-screen'>
    <div class='max-w-2xl mx-auto py-12 px-4'>
        <div class='bg-white rounded-lg shadow-lg p-8'>
            <h1 class='text-3xl font-bold text-gray-900 mb-6'>GitHub Visualizer Setup</h1>";

try {
    // Test database connection
    echo "<div class='mb-6'>
            <h2 class='text-xl font-semibold text-gray-800 mb-2'>Database Connection Test</h2>";
    
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    
    echo "<p class='text-green-600'>✅ Database connection successful!</p>";
    
    // Initialize database
    echo "<h2 class='text-xl font-semibold text-gray-800 mb-2 mt-6'>Database Initialization</h2>";
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE " . DB_NAME);
    
    echo "<p class='text-green-600'>✅ Database 'github_visualizer' created/verified!</p>";
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    echo "<p class='text-green-600'>✅ Users table created!</p>";
    
    // Create search_history table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS search_history (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            github_username VARCHAR(255) NOT NULL,
            profile_data JSON,
            searched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    
    echo "<p class='text-green-600'>✅ Search history table created!</p>";
    
    // Test GitHub API
    echo "<h2 class='text-xl font-semibold text-gray-800 mb-2 mt-6'>GitHub API Test</h2>";
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                'User-Agent: GitHub-Visualizer-App'
            ]
        ]
    ]);
    
    $response = file_get_contents('https://api.github.com/users/octocat', false, $context);
    
    if ($response !== false) {
        $data = json_decode($response, true);
        if (isset($data['login'])) {
            echo "<p class='text-green-600'>✅ GitHub API is accessible!</p>";
            echo "<p class='text-gray-600 text-sm'>Test user: @{$data['login']} - {$data['name']}</p>";
        } else {
            echo "<p class='text-yellow-600'>⚠️ GitHub API response unexpected format</p>";
        }
    } else {
        echo "<p class='text-red-600'>❌ GitHub API not accessible</p>";
    }
    
    echo "<div class='mt-8 p-4 bg-green-50 border border-green-200 rounded-lg'>
            <h3 class='text-lg font-semibold text-green-800 mb-2'>Setup Complete! 🎉</h3>
            <p class='text-green-700 mb-4'>Your GitHub Visualizer is ready to use!</p>
            <a href='index.html' class='inline-block bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition-colors'>
                Go to Application
            </a>
          </div>";
    
} catch (PDOException $e) {
    echo "<div class='mt-8 p-4 bg-red-50 border border-red-200 rounded-lg'>
            <h3 class='text-lg font-semibold text-red-800 mb-2'>Setup Failed ❌</h3>
            <p class='text-red-700 mb-2'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>
            <p class='text-red-600 text-sm'>Please check:</p>
            <ul class='text-red-600 text-sm list-disc list-inside mt-2'>
                <li>XAMPP is running (Apache and MySQL)</li>
                <li>Database credentials in api/config.php</li>
                <li>MySQL service is started</li>
            </ul>
          </div>";
} catch (Exception $e) {
    echo "<div class='mt-8 p-4 bg-red-50 border border-red-200 rounded-lg'>
            <h3 class='text-lg font-semibold text-red-800 mb-2'>Setup Failed ❌</h3>
            <p class='text-red-700'>Error: " . htmlspecialchars($e->getMessage()) . "</p>
          </div>";
}

echo "</div>
    </div>
</body>
</html>";
?>
