<?php
// Test different MySQL connection configurations

echo "<h1>MySQL Connection Test</h1>";

// Test 1: Default XAMPP configuration
try {
    echo "<h2>Test 1: Default XAMPP configuration</h2>";
    $pdo1 = new PDO(
        "mysql:host=127.0.0.1;port=3307;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    echo "<p style='color:green'>✅ Connection successful!</p>";
    echo "<p>Available databases:</p>";
    $stmt = $pdo1->query("SHOW DATABASES");
    echo "<ul>";
    while ($row = $stmt->fetch()) {
        echo "<li>" . $row['Database'] . "</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}

// Test 2: Using IP instead of localhost
try {
    echo "<h2>Test 2: Using IP instead of localhost</h2>";
    $pdo2 = new PDO(
        "mysql:host=127.0.0.1;port=3307;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    echo "<p style='color:green'>✅ Connection successful!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}

// Test 3: Using root password
try {
    echo "<h2>Test 3: Using root password</h2>";
    $pdo3 = new PDO(
        "mysql:host=127.0.0.1;port=3307;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    echo "<p style='color:green'>✅ Connection successful!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}

// Test 4: Using IP and root password
try {
    echo "<h2>Test 4: Using IP and root password</h2>";
    $pdo4 = new PDO(
        "mysql:host=127.0.0.1;port=3307;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    echo "<p style='color:green'>✅ Connection successful!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}

// Test 5: Using port 3306 explicitly
try {
    echo "<h2>Test 5: Using port 3306 explicitly</h2>";
    $pdo5 = new PDO(
        "mysql:host=127.0.0.1;port=3307;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    echo "<p style='color:green'>✅ Connection successful!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}

// Test 6: Using port 3307 (alternate MySQL port)
try {
    echo "<h2>Test 6: Using port 3307 (alternate MySQL port)</h2>";
    $pdo6 = new PDO(
        "mysql:host=127.0.0.1;port=3307;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    echo "<p style='color:green'>✅ Connection successful!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}

echo "<p><a href='index.html'>Back to Home</a></p>";
?>