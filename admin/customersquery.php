<?php

// Start session for authentication
session_start();

// Database connection parameters
$host = "localhost";
$username = "root";
$password = "";
$database = "vitapetsanimalclinic";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process status update if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'], $_POST['msg_id'], $_POST['status'])) {
    $msg_id = filter_var($_POST['msg_id'], FILTER_VALIDATE_INT);
    $new_status = $conn->real_escape_string($_POST['status']);

    if ($msg_id && in_array($new_status, ['unread', 'read', 'replied'])) {
        $update_stmt = $conn->prepare("UPDATE quick_message SET status = ? WHERE msg_id = ?");
        $update_stmt->bind_param("si", $new_status, $msg_id);
        $update_stmt->execute();
        $update_stmt->close();

        // Redirect to avoid form resubmission
        header("Location: customersquery.php");
        exit;
    }
}

// Get messages with client information
$sql = "SELECT m.msg_id, m.pet_name, m.message, m.status, m.created_at, 
               c.first_name, c.last_name, c.email, c.phone_number
        FROM quick_message m
        JOIN clients c ON m.client_id = c.id
        ORDER BY m.msg_id ASC";

$result = $conn->query($sql);

if (!$result) {
    die("Error fetching messages: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitapets Animal Clinic Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="adminCSS/customersquery.css">
</head>
<body>
    <style>
        /* Status Indicator Styles */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            color: #fff;
            text-transform: capitalize;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Specific Status Styles */
        .status-indicator.unread {
            background-color: #f39c12; /* Orange for Unread */
            color: #fff;
        }

        .status-indicator.read {
            background-color: #3498db; /* Blue for Read */
            color: #fff;
        }

        .status-indicator.replied {
            background-color: #2ecc71; /* Green for Processed */
            color: #fff;
        }

        /* Add hover effect for better interactivity */
        .status-indicator:hover {
            opacity: 0.9;
            transform: scale(1.05);
            transition: all 0.2s ease-in-out;
        }
    </style>
    <section class="head">
        <div class="navbar">
            <div class="brand">
                <img src="adminIMG/logobgremove 3.png" class="navbarlogo" alt="Logo">
                <h1>VITAPETS ANIMAL CLINIC <br> AND PET SUPPLIES</h1>
            </div>
            <div class="navigation">
                <div class="contact-info">
                    <div class="location">
                        <img src="adminIMG/location pink.png" alt="Location Icon" class="icon">
                        <span>1 Matina Aplaya Road, Talomo, Davao City, 8000 Davao del Sur</span>
                    </div>
                    <div class="phone">
                        <img src="adminIMG/telephone-call green 1.png" alt="Phone Icon" class="icon">
                        <span>+63 932 184 1256</span>
                    </div>
                </div>
                <div class="navButtons">
                    <ul>
                        <li><a href="admin.html">Home</a></li>
                        <li><a href="appointment.html">Appointment Request</a></li>
                        <li><a href="#" style="color:#B8DB0C;">Customer's Query</a></li>
                        <li><a href="../client/php/logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="customer">
        <div class="customer_query">
            <h1>Customer's Query</h1>
        </div>
    </section>
    <section class="customer_table">
        <table>
            <thead>
                <tr>
                    <th>Customer's First Name</th>
                    <th>Customer's Last Name</th>
                    <th>Pet Name</th>
                    <th>Email Address</th>
                    <th>Phone Number</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody id="customerTableBody">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['pet_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                            <td>
                                <span class="status-indicator <?php echo strtolower($row['status']); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="msg_id" value="<?php echo $row['msg_id']; ?>">
                                    <select name="status">
                                        <option value="unread" <?php echo ($row['status'] == 'Unread') ? 'selected' : ''; ?>>Unread</option>
                                        <option value="read" <?php echo ($row['status'] == 'Read') ? 'selected' : ''; ?>>Read</option>
                                        <option value="replied" <?php echo ($row['status'] == 'Replied') ? 'selected' : ''; ?>>Replied</option>
                                    </select>
                                    <button type="submit" name="update_status">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No messages found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
    <section class="footer">
        <!-- Footer content -->
    </section>
</body>
</html>

<?php
// Close connection
$conn->close();
?>