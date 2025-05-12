<?php
// Turn on error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>MySQL Connection Debugging</h2>";

// Test different connection scenarios
$tests = [
    [
        'name' => 'Current Settings (Empty Password)',
        'host' => 'localhost',
        'user' => 'vitapets',
        'pass' => '',
        'db' => 'vitapetsanimalclinic'
    ],
    [
        'name' => 'Root User (No Password)',
        'host' => 'localhost',
        'user' => 'root',
        'pass' => '',
        'db' => ''  // No specific database
    ],
    [
        'name' => 'Default MySQL User',
        'host' => 'localhost',
        'user' => 'mysql',
        'pass' => '',
        'db' => 'mysql'
    ]
];

// Try each connection option
foreach ($tests as $test) {
    echo "<h3>Testing: {$test['name']}</h3>";
    echo "Host: {$test['host']}, User: {$test['user']}, DB: " . ($test['db'] ? $test['db'] : 'None') . "<br>";
    
    try {
        $conn = @new mysqli($test['host'], $test['user'], $test['pass'], $test['db']);
        
        if ($conn->connect_error) {
            echo "<span style='color:red'>❌ Connection failed: " . htmlspecialchars($conn->connect_error) . "</span><br>";
        } else {
            echo "<span style='color:green'>✓ Connection successful!</span><br>";
            
            // If connected, try to list databases
            if (empty($test['db'])) {
                echo "<br>Available databases:<br>";
                $result = $conn->query("SHOW DATABASES");
                if ($result) {
                    echo "<ul>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<li>" . htmlspecialchars($row['Database']) . "</li>";
                    }
                    echo "</ul>";
                }
            } else {
                // If database selected, show tables
                echo "<br>Tables in {$test['db']}:<br>";
                $result = $conn->query("SHOW TABLES");
                if ($result) {
                    if ($result->num_rows == 0) {
                        echo "No tables found in this database.<br>";
                    } else {
                        echo "<ul>";
                        while ($row = $result->fetch_row()) {
                            echo "<li>" . htmlspecialchars($row[0]) . "</li>";
                        }
                        echo "</ul>";
                    }
                }
            }
            
            // Close connection
            $conn->close();
        }
    } catch (Exception $e) {
        echo "<span style='color:red'>❌ Exception: " . htmlspecialchars($e->getMessage()) . "</span><br>";
    }
    
    echo "<hr>";
}

// System information
echo "<h3>PHP & MySQL Information</h3>";

echo "PHP Version: " . phpversion() . "<br>";
echo "PHP Extensions:<br>";
echo "<ul>";
$extensions = get_loaded_extensions();
foreach ($extensions as $extension) {
    if (in_array(strtolower($extension), ['mysqli', 'mysql', 'pdo', 'pdo_mysql'])) {
        echo "<li><strong>" . htmlspecialchars($extension) . "</strong></li>";
    }
}
echo "</ul>";

// Server information
echo "<h3>Server Information</h3>";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "<br>";
echo "Script Path: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'Unknown') . "<br>";

// Additional MySQL information if any connection succeeded
echo "<h3>MySQL Configuration Suggestions</h3>";
echo "<ol>";
echo "<li>Check that the MySQL server is running</li>";
echo "<li>Verify that the 'vitapets' user exists in MySQL</li>";
echo "<li>Ensure the 'vitapetsanimalclinic' database exists</li>";
echo "<li>Make sure the 'vitapets' user has permissions on the 'vitapetsanimalclinic' database</li>";
echo "<li>Try using 'localhost' or '127.0.0.1' as the host name - sometimes MySQL treats them differently</li>";
echo "</ol>";

echo "<p>If you cannot resolve the issue, you may need to create a new user and database:</p>";
echo "<pre>
-- Run these commands as a MySQL administrator (like root)
CREATE DATABASE vitapetsanimalclinic;
CREATE USER 'vitapets'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON vitapetsanimalclinic.* TO 'vitapets'@'localhost';
FLUSH PRIVILEGES;
</pre>";
?>