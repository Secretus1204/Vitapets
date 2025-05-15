<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$user_email = $_SESSION['email'] ?? '';

$host = "localhost";
$username = "root";
$password = "";
$database = "vitapetsanimalclinic";
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = false;
if ($user_email) {
    $where = ["email = ?"];
    $params = [$user_email];
    $types = 's';

    if (isset($_GET['today_only']) && $_GET['today_only'] == '1') {
        $where[] = "SelectedDate = CURDATE()";
    }
    if (!empty($_GET['status_filter'])) {
        $where[] = "Status = ?";
        $params[] = $_GET['status_filter'];
        $types .= 's';
    }

    $sql = "SELECT booked_id, client_name, email, phone_number, pet_name, pet_species, PetGender, PetAge, PetColorMarking, PurposeOfAppointment, PreferredTime, SelectedDate, ReasonOfVisit, Status
            FROM appointment_view WHERE " . implode(' AND ', $where) . " ORDER BY booked_id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
}
    
if (!$result) {
    echo "<pre>SQL: $sql\nParams: "; print_r($params); echo "\nTypes: $types\nError: {$conn->error}</pre>";
    die("Error fetching appointments: {$conn->error}");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitapets Animal Clinic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/appointment.css">
    <link rel="stylesheet" href="../CSS/header.css">
    <script src="../javascript/header.js" defer></script>
</head>
<style>
    .profile {
    display: flex;
    align-items: center;
    cursor: pointer;
    margin-left: 770px; /* Adjusted margin for better alignment */
    margin-top: -75px;
    gap: 0px; /* Add spacing between the icon and the arrow */
}
    </style>
<body>
    <section class="head">
        <div class="navbar">
            <div class="brand">
                <img src="../img/logobgremove 3.png" class="navbarlogo" alt="Logo">
                <h1>VITAPETS ANIMAL CLINIC <br> AND PET SUPPLIES</h1>
            </div>
            <div class="navigation">
                <div class="contact-info">
                    <div class="location">
                    <img src="../img/location pink.png" alt="Location Icon" class="icon">
                    <span>1 Matina Aplaya Road, Talomo, Davao City, 8000 Davao del Sur</span>
                    </div>
                    <div class="phone">
                    <img src="../img/telephone-call green 1.png" alt="Phone Icon" class="icon">
                    <span>+63 932 184 1256</span>
                    </div>
                </div>
                <div class="nav-row">
                   <div class="navButtons">
                        <ul>
                            <li><a href="../html/mainpage.php" class="home-link">Home</a></li>
                            <li><a href="../html/OurServices.php" class="services-link">Services</a></li>
                            <li><a href="../html/aboutUs.php" class="about-link">About Us</a></li>
                            <li><a href="../html/ContactUs.php" class="contact-link">Contact Us</a></li>
                        </ul>
                    </div>
                   <?php if($is_logged_in): ?>
                    <!-- Show profile section if logged in -->
                    <div class="profile" id="profileToggle">
                        <img src="../img/right-arrow.png" alt="Arrow" class="arrow" id="arrowIcon">
                        <img src="../img/profile-user.png" alalt="Profile" class="profilepic">
                    </div>
                    <!-- Profile dropdown menu -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <ul>
                            <li><a href="../html/editProfile.php">Account</a></li>
                            <li><a href="../html/userappointments.php">Appointments</a></li>
                            <li><a href="../php/logout.php">Logout</a></li>
                        </ul>
                    </div>
                    <?php else: ?>
                    <!-- Show signup/login buttons if not logged in -->
                    <div class="buttons">
                        <a href="../html/register.php">
                        <button class="signup">Sign Up</button>
                        </a>
                        <a href="../html/login.php">
                        <button class="login">Log In</button>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            </div>
        </div>
    </section>
    <section class="appointment">
        <div class="appointment_requests">
            <h1>Appointment Requested</h1>
        </div>
         <!-- Filter Form Start -->
        <form method="GET" class="appointment-filter">
            <label>
                <input type="checkbox" name="today_only" value="1" <?php if(isset($_GET['today_only'])) echo 'checked'; ?>>
                Show only today's appointments
            </label>
            <label>
                Status:
                <select name="status_filter">
                    <option value="">All</option>
                    <option value="Pending" <?php if(isset($_GET['status_filter']) && $_GET['status_filter']=='Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Done" <?php if(isset($_GET['status_filter']) && $_GET['status_filter']=='Done') echo 'selected'; ?>>Done</option>
                    <option value="Cancelled" <?php if(isset($_GET['status_filter']) && $_GET['status_filter']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>
            </label>
            <button type="submit">Filter</button>
        </form>
        <!-- Filter Form End -->
    </section>
   <section class="appointment_table">
    <div class="table-slider-wrapper">
          <div class="table-slider" id="tableSlider">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Pet Name</th>
                        <th>Species</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Color Marking</th>
                        <th>Purpose of Appointment</th>
                        <th>Preferred Time</th>
                        <th>Appointment Date</th>
                        <th>Reason of Visit</th>
                        <th>Status</th>
                        <th>Mark As Done</th>
                    </tr>
                </thead>
                <tbody id="appointmentTableBody">
                    <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['booked_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                    <td><?php echo htmlspecialchars($row['pet_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['pet_species']); ?></td>
                                    <td><?php echo htmlspecialchars($row['PetGender']); ?></td>
                                    <td><?php echo htmlspecialchars($row['PetAge']); ?></td>
                                    <td><?php echo htmlspecialchars($row['PetColorMarking']); ?></td>
                                    <td><?php echo htmlspecialchars($row['PurposeOfAppointment']); ?></td>
                                    <td><?php echo htmlspecialchars($row['PreferredTime']); ?></td>
                                    <td><?php echo htmlspecialchars($row['SelectedDate']); ?></td>
                                    <td>
                                        <button type="button" class="view-reason-btn"
                                            data-reason="<?php echo htmlspecialchars($row['ReasonOfVisit'], ENT_QUOTES); ?>">
                                            View
                                        </button>
                                    </td>
                                    <td>
                                        <span class="status-indicator <?php echo strtolower($row['Status']); ?>">
                                            <?php echo ucfirst($row['Status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="booked_id" value="<?php echo $row['booked_id']; ?>">
                                            <select name="status">
                                                <option value="Pending" <?php echo ($row['Status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="Done" <?php echo ($row['Status'] == 'Done') ? 'selected' : ''; ?>>Done</option>
                                                <option value="Cancelled" <?php echo ($row['Status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <button class="updatebtn" type="submit" name="update_status">Update</button>
                                        </form>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                            <input type="hidden" name="delete_id" value="<?php echo $row['booked_id']; ?>">
                                            <button class="deletebtn" type="submit" name="delete_appointment" style="background:#e74c3c;color:#fff;border:none;border-radius:5px;padding:5px 10px;margin-left:5px;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="15">No appointments found.</td>
                            </tr>
                        <?php endif; ?>
                </tbody>
            </table>
      </div>
    </div>
    <!-- Add this slider under the table -->
    <div class="table-slider-controls" style="text-align:center; margin-top:10px;">
        <button class="slider-btn left" id="slideLeftBottom" aria-label="Scroll left">&#8592;</button>
        <button class="slider-btn right" id="slideRightBottom" aria-label="Scroll right">&#8594;</button>
    </div>
</section>
    </section>
    <section class="reasonOfVisit">
        <div class="reason-box">
            <textarea id="visitReason" readonly placeholder="Customer's Reason of Visit"></textarea>
        </div>        
    </section>    
    <section class="footer">
        <div class="footer-container">
            <div class="logo"><img src="../img/logobgremove 4.png" alt=""></div>
            <div class="footer-icons">
                <img src="../img/location pink.png" alt="" class="pink">
                <img src="../img/telephone-call green 1.png" alt="" class="green">
                <img src="../img/facebook skybleu.png" alt="" class="skybleu">
            </div>
            <div class="footer-details">
                <p class="footer-address">1 Matina Aplaya Road, Talomo, Davao City, 8000 Davao del Sur</p>
                <p class="footer-cp">+63 932 184 1256</p>
                <a href="http://www.facebook.com/vitapetsanimalclinic" class="footer-fb">https://www.facebook.com/vitapetsanimalclinic</a>
            </div>
            <div class="footer-quicklinks">
                <h1>Quick Links</h1>
                <ul>
                    <li><a href="../html/mainpage.php">Home</a></li>
                    <li><a href="../html/OurServices.php">Our Services</a></li>
                    <li><a href="../html/aboutUs.php">About Us</a></li>
                    <li><a href="../html/ContactUs.php">Contact Us</a></li>
                    <li><a href="../html/BookSchedule.php">Book Schedule</a></li>                
                </ul>
            </div>
            <div class="footer-services">
                <h1>Our Services</h1>
                <ul>
                    <li><a href="#">Vaccinations</a></li>
                    <li><a href="#">Desexing procedures</a></li>
                    <li><a href="#">Grooming</a></li>
                    <li><a href="#">Internal Medicine</a></li>
                    <li><a href="#">Routine Surgery</a></li>
                </ul>
            </div>
            
            <div class="footer-services2">
                <ul>
                    <li><a href="#">Orthopedic Surgery</a></li>
                    <li><a href="#">Cataract Services</a></li>
                </ul>
            </div>
        </div>
        <div class="foooter-line"></div>
        <div class="copyright">
            <div class="copyright-container">
                <p class="isbogens">Copyright © 2025. VitaPets Animal Clinic and Pet Supplies</p>
                <p>Follow us on: </p>
                <img src="../img/facebook 3.png" alt="" class="fb">
                <a href="#top" class="scroll-to-top"> <img src="../img/right-arrow.png" alt="" class="arrow"></a>

            </div>
        </div>
    </section>  
    <script>
        const isLoggedIn = <?php echo json_encode($is_logged_in); ?>;
        document.addEventListener('DOMContentLoaded', function() {
        const reasonTextarea = document.getElementById('visitReason');
        document.querySelectorAll('.view-reason-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                reasonTextarea.value = btn.getAttribute('data-reason');
                reasonTextarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        const tableSlider = document.getElementById('tableSlider');
        // Bottom slider buttons
        document.getElementById('slideLeftBottom').onclick = function() {
            tableSlider.scrollBy({ left: -300, behavior: 'smooth' });
        };
        document.getElementById('slideRightBottom').onclick = function() {
            tableSlider.scrollBy({ left: 300, behavior: 'smooth' });
        };
    });
    </script>
</body>
</html>
