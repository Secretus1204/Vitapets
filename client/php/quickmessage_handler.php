<?php
session_start();

// Database connection parameters
$host = "localhost";
$username = "root";
$password = "";
$database = "vitapetsanimalclinic";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    // Redirect to error page or show error
    header("Location: ../html/mainpage.php?error=db");
    exit;
}

// Only allow logged-in users
if (!isset($_SESSION['user_id'], $_SESSION['email'])) {
    header("Location: ../html/mainpage.php?error=login");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['email'];
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $phone_number = $conn->real_escape_string($_POST['phone_number']);
    $pet_name = $conn->real_escape_string($_POST['pet_name']);
    $message = $conn->real_escape_string($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO quick_message (first_name, last_name, email, phone_number, pet_name, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $first_name, $last_name, $email, $phone_number, $pet_name, $message);

    if ($stmt->execute()) {
        header("Location: ../html/mainpage.php?success=1");
    } else {
        header("Location: ../html/mainpage.php?error=save");
    }
    $stmt->close();
    $conn->close();
    exit;
} else {
    header("Location: ../html/mainpage.php?error=method");
    exit;
}
?>