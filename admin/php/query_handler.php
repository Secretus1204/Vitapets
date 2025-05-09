<?php
// admin/query_handler.php
include('database_connection.php');

// Fetch all customer queries
$sql = "SELECT * FROM contact_messages";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['first_name'] . "</td>
                <td>" . $row['last_name'] . "</td>
                <td>" . $row['pet_name'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['phone_number'] . "</td>
                <td>" . $row['message'] . "</td>
                <td>" . $row['status'] . "</td>
                <td><button onclick='markQueryAsDone(" . $row['message_id'] . ")'>Mark as Done</button></td>
              </tr>";
    }
} else {
    echo "No queries found.";
}
?>
