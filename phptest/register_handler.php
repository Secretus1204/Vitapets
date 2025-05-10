<?php
// Database connection parameters
$servername = "localhost";
$username = "root"; // Adjust as per your database credentials
$password = ""; // Adjust as per your database credentials
$dbname = "vitapets";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process only POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from form
    $email = $_POST['email'] ?? '';
    $firstName = $_POST['first_name'] ?? '';
    $lastName = $_POST['last_name'] ?? '';
    $phoneNumber = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Validate required fields
    if (empty($email) || empty($firstName) || empty($lastName) || empty($phoneNumber) || empty($password)) {
        echo "All fields are required";
        exit;
    }

    // Check if the email already exists
    $checkEmail = $conn->prepare("SELECT email FROM clients WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();
    
    if ($result->num_rows > 0) {
        echo "Email already exists. Please use a different email.";
        exit;
    }
    
    // Generate a placeholder for Firebase UID (since we're not using Firebase)
    $placeholder_uid = uniqid('local_', true);

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO clients (email, first_name, last_name, phone_number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssss", $email, $firstName, $lastName, $phoneNumber);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to login page after successful registration
        header("Location: login.html");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
} else {
    echo "Invalid request method";
}

// Close connection
$conn->close();
?>