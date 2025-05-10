<?php
// admin/database_connection.php

$servername = "localhost"; // usually localhost
$username = "root"; // replace with your database username
$password = ""; // replace with your database password
$dbname = "VitaPets"; // replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
