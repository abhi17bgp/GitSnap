<?php
/**
 * Database Viewer for GitHub Profile Visualizer
 * This script allows you to view your database structure and contents
 */

require_once 'api/config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>GitHub Visualizer - Database Viewer</title>
    <script src='https://cdn.tailwindcss.com'></script>
</head>
<body class='bg-gray-50 min-h-screen'>
    <div class='max-w-6xl mx-auto py-12 px-4'>
        <div class='bg-white rounded-lg shadow-lg p-8'>
            <h1 class='text-3xl font-bold text-gray-900 mb-6'>GitHub Visualizer Database Viewer</h1>";

try {
    // Connect to the database
    $pdo = getDBConnection();
    
    echo "<div class='mb-6'>
            <h2 class='text-xl font-semibold text-gray-800 mb-2'>Database Connection</h2>
            <p class='text-green-600'>✅ Connected to database: " . DB_NAME . " on " . DB_HOST . ":" . DB_PORT . "</p>
          </div>";
    
    // Get all tables
    echo "<div class='mb-6'>
            <h2 class='text-xl font-semibold text-gray-800 mb-2'>Database Tables</h2>";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<ul class='list-disc list-inside mb-4'>";
        foreach ($tables as $table) {
            echo "<li class='text-blue-600 cursor-pointer hover:underline' onclick='showTable(\"$table\")'>$table</li>";
        }
        echo "</ul>";
        
        // Display table structure and data
        foreach ($tables as $table) {
            echo "<div id='$table' class='table-content hidden mb-8'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-2'>Table: $table</h3>";
            
            // Show table structure
            echo "<div class='mb-4'>
                    <h4 class='font-medium text-gray-700 mb-2'>Table Structure:</h4>
                    <div class='overflow-x-auto'>
                        <table class='min-w-full bg-white border border-gray-200'>
                            <thead>
                                <tr>
                                    <th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>Field</th>
                                    <th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>Type</th>
                                    <th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>Null</th>
                                    <th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>Key</th>
                                    <th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>Default</th>
                                    <th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>Extra</th>
                                </tr>
                            </thead>
                            <tbody>";
            
            $columns = $pdo->query("DESCRIBE $table")->fetchAll();
            foreach ($columns as $column) {
                echo "<tr>
                        <td class='px-4 py-2 border-b border-gray-200'>{$column['Field']}</td>
                        <td class='px-4 py-2 border-b border-gray-200'>{$column['Type']}</td>
                        <td class='px-4 py-2 border-b border-gray-200'>{$column['Null']}</td>
                        <td class='px-4 py-2 border-b border-gray-200'>{$column['Key']}</td>
                        <td class='px-4 py-2 border-b border-gray-200'>{$column['Default']}</td>
                        <td class='px-4 py-2 border-b border-gray-200'>{$column['Extra']}</td>
                      </tr>";
            }
            
            echo "</tbody>
                    </table>
                </div>
            </div>";
            
            // Show table data
            echo "<div>
                    <h4 class='font-medium text-gray-700 mb-2'>Table Data:</h4>
                    <div class='overflow-x-auto'>
                        <table class='min-w-full bg-white border border-gray-200'>
                            <thead>
                                <tr>";
            
            // Get column names for headers
            foreach ($columns as $column) {
                echo "<th class='px-4 py-2 border-b border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase'>{$column['Field']}</th>";
            }
            
            echo "</tr>
                </thead>
                <tbody>";
            
            // Get table data
            $rows = $pdo->query("SELECT * FROM $table LIMIT 100")->fetchAll();
            if (count($rows) > 0) {
                foreach ($rows as $row) {
                    echo "<tr>";
                    foreach ($columns as $column) {
                        $field = $column['Field'];
                        $value = isset($row[$field]) ? htmlspecialchars($row[$field]) : 'NULL';
                        echo "<td class='px-4 py-2 border-b border-gray-200'>$value</td>";
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='" . count($columns) . "' class='px-4 py-2 border-b border-gray-200 text-center'>No data found</td></tr>";
            }
            
            echo "</tbody>
                </table>
            </div>
        </div>
    </div>";
        }
    } else {
        echo "<p class='text-red-600'>No tables found in the database.</p>";
    }
    
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='mb-6'>
            <h2 class='text-xl font-semibold text-gray-800 mb-2'>Database Error</h2>
            <p class='text-red-600'>❌ " . $e->getMessage() . "</p>
          </div>";
}

echo "<div class='mt-6'>
        <a href='index.html' class='inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded'>Back to Home</a>
      </div>
    </div>
</div>

<script>
function showTable(tableName) {
    // Hide all table content divs
    const tableContents = document.querySelectorAll('.table-content');
    tableContents.forEach(div => {
        div.classList.add('hidden');
    });
    
    // Show the selected table
    const selectedTable = document.getElementById(tableName);
    if (selectedTable) {
        selectedTable.classList.remove('hidden');
    }
}
</script>

</body>
</html>";
?>