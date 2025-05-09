<?php
// client/book_schedule_handler.php
include('database_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $pet_name = $_POST['pet_name'];
    $species = $_POST['species'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $purpose = $_POST['purpose'];
    $preferred_time = $_POST['preferred_time'];
    $appointment_date = $_POST['appointment_date'];

    // Insert into appointments table
    $sql = "INSERT INTO appointments (first_name, last_name, pet_name, species, email, phone_number, purpose, preferred_time, appointment_date)
            VALUES ('$first_name', '$last_name', '$pet_name', '$species', '$email', '$phone_number', '$purpose', '$preferred_time', '$appointment_date')";

    if ($conn->query($sql) === TRUE) {
        echo "Appointment booked successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
