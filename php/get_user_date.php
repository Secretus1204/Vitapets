<?php
include 'database_connection.php';

$data = json_decode(file_get_contents("php://input"));
$firebase_uid = $data->firebase_uid;

$query = "SELECT * FROM clients WHERE firebase_uid = '$firebase_uid'";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);

if ($user_data) {
    echo json_encode(["success" => true, "data" => $user_data]);
} else {
    echo json_encode(["success" => false]);
}
?>
