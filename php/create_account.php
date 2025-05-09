<?php
include 'database_connection.php';

// Set header to allow JSON input and output
header("Content-Type: application/json");

// Decode incoming JSON data
$data = json_decode(file_get_contents("php://input"));

if (!$data) {
    echo json_encode(["success" => false, "error" => "Invalid JSON input."]);
    exit();
}

$firebase_uid = $data->firebase_uid ?? '';
$email = $data->email ?? '';
$first_name = $data->first_name ?? '';
$last_name = $data->last_name ?? '';
$phone_number = $data->phone_number ?? '';

// Check for missing fields
if (empty($firebase_uid) || empty($email) || empty($first_name) || empty($last_name) || empty($phone_number)) {
    echo json_encode(["success" => false, "error" => "Missing required fields."]);
    exit();
}

// Use prepared statements to avoid SQL injection
$query = "INSERT INTO clients (firebase_uid, email, first_name, last_name, phone_number) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    echo json_encode(["success" => false, "error" => "Prepare failed: " . mysqli_error($conn)]);
    exit();
}

mysqli_stmt_bind_param($stmt, "sssss", $firebase_uid, $email, $first_name, $last_name, $phone_number);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$conn) {
    die(json_encode(["success" => false, "error" => "Connection failed: " . mysqli_connect_error()]));
}

?>
