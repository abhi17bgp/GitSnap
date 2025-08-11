<?php
session_start();

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'config.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

switch ($action) {
    case 'request_reset':
        handleResetRequest($input);
        break;
    case 'verify_token':
        verifyResetToken($input);
        break;
    case 'reset_password':
        resetPassword($input);
        break;
    default:
        sendJSONResponse(['success' => false, 'message' => 'Invalid action'], 400);
}

function handleResetRequest($input) {
    $email = trim($input['email'] ?? '');
    
    if (empty($email)) {
        sendJSONResponse(['success' => false, 'message' => 'Email is required'], 400);
    }
    
    if (!isValidEmail($email)) {
        sendJSONResponse(['success' => false, 'message' => 'Invalid email format'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            // For security reasons, don't reveal that the email doesn't exist
            sendJSONResponse(['success' => true, 'message' => 'If your email exists in our system, you will receive a password reset link']);
        }
        
        // Generate a reset token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Create password_resets table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS password_resets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at TIMESTAMP NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // Delete any existing tokens for this email
        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);
        
        // Store the new token
        $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$email, $token, $expires]);
        
        // In a real application, you would send an email with a reset link
        // For this demo, we'll just return the token in the response
        sendJSONResponse([
            'success' => true, 
            'message' => 'If your email exists in our system, you will receive a password reset link',
            'debug_token' => $token // Remove this in production
        ]);
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function verifyResetToken($input) {
    $token = $input['token'] ?? '';
    
    if (empty($token)) {
        sendJSONResponse(['success' => false, 'message' => 'Token is required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT email, expires_at FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        
        if (!$reset) {
            sendJSONResponse(['success' => false, 'message' => 'Invalid or expired token'], 400);
        }
        
        // Check if token is expired
        if (strtotime($reset['expires_at']) < time()) {
            sendJSONResponse(['success' => false, 'message' => 'Token has expired'], 400);
        }
        
        sendJSONResponse(['success' => true, 'email' => $reset['email']]);
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function resetPassword($input) {
    $token = $input['token'] ?? '';
    $password = $input['password'] ?? '';
    
    if (empty($token) || empty($password)) {
        sendJSONResponse(['success' => false, 'message' => 'Token and password are required'], 400);
    }
    
    if (strlen($password) < 6) {
        sendJSONResponse(['success' => false, 'message' => 'Password must be at least 6 characters'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Get the email associated with the token
        $stmt = $pdo->prepare("SELECT email, expires_at FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        
        if (!$reset) {
            sendJSONResponse(['success' => false, 'message' => 'Invalid or expired token'], 400);
        }
        
        // Check if token is expired
        if (strtotime($reset['expires_at']) < time()) {
            sendJSONResponse(['success' => false, 'message' => 'Token has expired'], 400);
        }
        
        $email = $reset['email'];
        $hashedPassword = hashPassword($password);
        
        // Update the user's password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $email]);
        
        // Delete the used token
        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
        
        sendJSONResponse(['success' => true, 'message' => 'Password has been reset successfully']);
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>