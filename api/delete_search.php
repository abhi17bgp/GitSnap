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
    handleDeleteSearch($input);
} else {
    sendJSONResponse(['success' => false, 'message' => 'Invalid method'], 405);
}

function handleDeleteSearch($input) {
    $userId = $input['user_id'] ?? null;
    $githubUsername = $input['github_username'] ?? '';
    
    if (!$userId || empty($githubUsername)) {
        sendJSONResponse(['success' => false, 'message' => 'User ID and GitHub username are required'], 400);
        return;
    }
    
    try {
        $pdo = getDBConnection();
        
        // Delete search from database
        $stmt = $pdo->prepare("DELETE FROM search_history WHERE user_id = ? AND github_username = ?");
        $result = $stmt->execute([$userId, $githubUsername]);
        
        if ($result && $stmt->rowCount() > 0) {
            sendJSONResponse([
                'success' => true,
                'message' => 'Search deleted successfully'
            ]);
        } else {
            sendJSONResponse([
                'success' => false,
                'message' => 'No matching search found to delete'
            ], 404);
        }
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>