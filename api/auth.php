<?php
session_start(); // Start session at the very top

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'config.php';

// Initialize database
initializeDatabase();

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// For GET requests, allow "status" check without JSON body
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];
} else {
    $action = $input['action'] ?? '';
}

switch ($action) {
    case 'signup':
        handleSignup($input);
        break;
    case 'login':
        handleLogin($input);
        break;
    case 'logout':
        handleLogout();
        break;
    case 'status':
        checkLoginStatus();
        break;
    case 'reset_password':
        handleResetPassword($input);
        break;
    default:
        sendJSONResponse(['success' => false, 'message' => 'Invalid action'], 400);
}

function handleSignup($input) {
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        sendJSONResponse(['success' => false, 'message' => 'All fields are required'], 400);
    }

    if (!isValidEmail($email)) {
        sendJSONResponse(['success' => false, 'message' => 'Invalid email format'], 400);
    }

    if (strlen($password) < 6) {
        sendJSONResponse(['success' => false, 'message' => 'Password must be at least 6 characters'], 400);
    }

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            sendJSONResponse(['success' => false, 'message' => 'Email already registered'], 400);
        }

        $hashedPassword = hashPassword($password);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword]);
        $userId = $pdo->lastInsertId();

        sendJSONResponse([
            'success' => true,
            'message' => 'Account created successfully',
            'user' => [
                'id' => $userId,
                'name' => $name,
                'email' => $email
            ]
        ]);
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function handleLogin($input) {
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if (empty($email) || empty($password)) {
        sendJSONResponse(['success' => false, 'message' => 'Email and password are required'], 400);
    }

    if (!isValidEmail($email)) {
        sendJSONResponse(['success' => false, 'message' => 'Invalid email format'], 400);
    }

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !verifyPassword($password, $user['password'])) {
            sendJSONResponse(['success' => false, 'message' => 'Invalid email or password'], 401);
        }

        // Store user in PHP session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ];

        sendJSONResponse([
            'success' => true,
            'message' => 'Login successful',
            'user' => $_SESSION['user']
        ]);
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function handleLogout() {
    $_SESSION = [];
    session_destroy();
    sendJSONResponse(['success' => true, 'message' => 'Logged out successfully']);
}

function checkLoginStatus() {
    if (!empty($_SESSION['user'])) {
        sendJSONResponse(['loggedIn' => true, 'user' => $_SESSION['user']]);
    } else {
        sendJSONResponse(['loggedIn' => false]);
    }
}

// Function removed as we're not using the forgot password flow anymore

function handleResetPassword($input) {
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        sendJSONResponse(['success' => false, 'message' => 'Email and password are required'], 400);
    }
    
    if (strlen($password) < 6) {
        sendJSONResponse(['success' => false, 'message' => 'Password must be at least 6 characters'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if the email exists in the users table
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendJSONResponse(['success' => false, 'message' => 'No account found with this email address'], 400);
            return;
        }
        
        $hashedPassword = hashPassword($password);
        
        // Update the user's password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $email]);
        
        sendJSONResponse(['success' => true, 'message' => 'Password has been reset successfully']);
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>
