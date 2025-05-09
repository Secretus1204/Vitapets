<?php
// client/contact_us_handler.php
include('database_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $pet_name = $_POST['pet_name'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Insert into contact_messages table
    $sql = "INSERT INTO contact_messages (first_name, last_name, pet_name, phone_number, email, message)
            VALUES ('$first_name', '$last_name', '$pet_name', '$phone_number', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Your message has been sent successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
