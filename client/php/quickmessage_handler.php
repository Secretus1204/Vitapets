<?php
// Database connection parameters
$host = "localhost";
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$database = "vitapetsanimalclinic";
header('Content-Type: application/json'); // Set response type to JSON

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);

    // Check if the user exists in the database
    $userCheckQuery = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $userCheckQuery->bind_param("s", $email);
    $userCheckQuery->execute();
    $userCheckQuery->store_result();

    if ($userCheckQuery->num_rows === 0) {
        // User does not exist
        echo json_encode(["status" => "error", "message" => "You need to log in or create an account to send a message."]);
        $userCheckQuery->close();
        $conn->close();
        exit;
    }

    $userCheckQuery->close();

    // Proceed with saving the message
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $phone_number = $conn->real_escape_string($_POST['phone_number']);
    $pet_name = $conn->real_escape_string($_POST['pet_name']);
    $message = $conn->real_escape_string($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO quick_message (first_name, last_name, email, phone_number, pet_name, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $first_name, $last_name, $email, $phone_number, $pet_name, $message);


    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Message submitted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error saving message: " . $conn->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
   
?>