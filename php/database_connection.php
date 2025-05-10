<?php
$servername = "localhost";
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "vitapets"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully to database";
}
?>
