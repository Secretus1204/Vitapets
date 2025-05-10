<?php
// admin/appointment_handler.php
include('database_connection.php');

// Fetch all appointments
$sql = "SELECT * FROM appointments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['first_name'] . "</td>
                <td>" . $row['last_name'] . "</td>
                <td>" . $row['pet_name'] . "</td>
                <td>" . $row['species'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['phone_number'] . "</td>
                <td>" . $row['purpose'] . "</td>
                <td>" . $row['preferred_time'] . "</td>
                <td>" . $row['appointment_date'] . "</td>
                <td>" . $row['status'] . "</td>
                <td><button onclick='markAsDone(" . $row['appointment_id'] . ")'>Mark as Done</button></td>
              </tr>";
    }
} else {
    echo "No appointments found.";
}
?>
