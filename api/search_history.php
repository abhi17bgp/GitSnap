<?php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleSaveSearch($input);
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    handleGetSearchHistory($input);
} else {
    sendJSONResponse(['success' => false, 'message' => 'Invalid method'], 405);
}

function handleSaveSearch($input) {
    $userId = $input['user_id'] ?? null;
    $githubUsername = $input['github_username'] ?? '';
    $profileData = $input['profile_data'] ?? '';
    
    if (!$userId || empty($githubUsername)) {
        sendJSONResponse(['success' => false, 'message' => 'User ID and GitHub username are required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Save search to database
        $stmt = $pdo->prepare("INSERT INTO search_history (user_id, github_username, profile_data) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $githubUsername, $profileData]);
        
        sendJSONResponse([
            'success' => true,
            'message' => 'Search saved successfully'
        ]);
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function handleGetSearchHistory($input) {
    $userId = $_GET['user_id'] ?? null;
    
    if (!$userId) {
        sendJSONResponse(['success' => false, 'message' => 'User ID is required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Get recent searches for user
        $stmt = $pdo->prepare("
            SELECT github_username, profile_data, searched_at 
            FROM search_history 
            WHERE user_id = ? 
            ORDER BY searched_at DESC 
            LIMIT 10
        ");
        $stmt->execute([$userId]);
        $searches = $stmt->fetchAll();
        
        // Process the data
        $processedSearches = [];
        foreach ($searches as $search) {
            $profileData = json_decode($search['profile_data'], true);
            $processedSearches[] = [
                'github_username' => $search['github_username'],
                'name' => $profileData['name'] ?? $search['github_username'],
                'avatar_url' => $profileData['avatar_url'] ?? '',
                'searched_at' => $search['searched_at']
            ];
        }
        
        sendJSONResponse([
            'success' => true,
            'searches' => $processedSearches
        ]);
        
    } catch (PDOException $e) {
        sendJSONResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>
