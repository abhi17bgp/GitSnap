<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'config.php';

// Initialize database
initializeDatabase();

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleDeleteAccount($input);
} else {
    sendJSONResponse(['success' => false, 'message' => 'Invalid method'], 405);
}

function handleDeleteAccount($input) {
    $userId = $input['user_id'] ?? null;
    
    if (!$userId) {
        sendJSONResponse(['success' => false, 'message' => 'User ID is required'], 400);
        return;
    }
    
    try {
        $pdo = getDBConnection();
        
        // Start transaction to ensure all deletions succeed or fail together
        $pdo->beginTransaction();
        
        // Delete user's search history first (due to foreign key constraint)
        $stmt = $pdo->prepare("DELETE FROM search_history WHERE user_id = ?");
        $stmt->execute([$userId]);
        
        // Delete the user account
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $result = $stmt->execute([$userId]);
        
        if ($result && $stmt->rowCount() > 0) {
            // Commit the transaction
            $pdo->commit();
            
            sendJSONResponse([
                'success' => true,
                'message' => 'Account deleted successfully'
            ]);
        } else {
            // Rollback if user not found
            $pdo->rollBack();
            
            sendJSONResponse([
                'success' => false,
                'message' => 'No account found with this ID'
            ], 404);
        }
        
    } catch (PDOException $e) {
        // Rollback on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>