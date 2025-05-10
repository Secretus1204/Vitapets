<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitapets Animal Clinic - Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/register.css">
    <script src="../javascript/emailregister.js" defer type="module"></script>

</head>
<body>
    <div class="main-container">
        <div class="logo-container">
            <img src="../img/logo.png" alt="Vitapets Logo" class="form-logo">
        </div>
        <div class="form-container">
            <h1>Sign Up</h1>
            <?php
            // Display error message if any
            if (isset($_GET['error'])) {
                echo '<div class="error-message">' . htmlspecialchars($_GET['error']) . '</div>';
            }
            ?>
            <form action="../phptest/register_handler.php" method="POST">
                <input type="email" id="useremail" name="email" placeholder="Email" required>
                <div class="name-fields">
                    <input type="text" id="userfname" name="first_name" placeholder="First Name" required>
                    <input type="text" id="userlname" name="last_name" placeholder="Last Name" required>
                </div>             
                <input type="text" id="userphone" name="phone" placeholder="Phone Number" required>                                  
                <input type="password" id="userpassword" name="password" placeholder="Password" required>
                <input type="password" id="userconfirmpassword" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" id="createaccount">Create Account</button>
            </form>
            <p>Already have an account? <a href="login.html">Login Here</a></p>
            <script type="module">
                                // Import the functions you need from the SDKs you need
                import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
                import { getDatabase, ref, set, get, child } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-database.js";

                // Your web app's Firebase configuration
                const firebaseConfig = {
                apiKey: "AIzaSyAZufKugokV0L2Hg6_t5sNo3l5IXHoUwzI",
                authDomain: "vitapetsanimalclinic-login.firebaseapp.com",
                databaseURL: "https://vitapetsanimalclinic-login-default-rtdb.asia-southeast1.firebasedatabase.app/",
                projectId: "vitapetsanimalclinic-login",
                storageBucket: "vitapetsanimalclinic-login.firebasestorage.app",
                messagingSenderId: "700426312029",
                appId: "1:700426312029:web:bfe136d81733330bb770b4"
                };

                // Initialize Firebase
                const app = initializeApp(firebaseConfig);
                const database = getDatabase(app);

                document.getElementById("submit").addEventListener("click", function (e) {
                e.preventDefault();

                const userEmail = document.getElementById("useremail").value;
                const userFname = document.getElementById("userfname").value;
                const userLname = document.getElementById("userlname").value;
                const userPassword = document.getElementById("userpassword").value;
                const userPhone = document.getElementById("userphone").value;

                // Reference to the database
                const dbRef = ref(database);

                // Check if the email already exists
                get(child(dbRef, `Customers/`)).then((snapshot) => {
                    if (snapshot.exists()) {
                    const customers = snapshot.val();
                    let emailExists = false;

                    // Loop through the customers to check if the email exists
                    for (const key in customers) {
                        if (customers[key].email === userEmail) {
                        emailExists = true;
                        break;
                        }
                    }

                    if (emailExists) {
                        alert("Account with this email already exists!");
                    } else {
                        // If email does not exist, create the account
                        set(ref(database, 'Customers/' + userFname), {
                        userfname: userFname,
                        userlname: userLname,
                        password: userPassword,
                        email: userEmail,
                        phone: userPhone
                        }).then(() => {
                        alert("Account Created Successfully");
                        window.location.href = "login.html";
                        }).catch((error) => {
                        console.error("Error creating account:", error);
                        });
                    }
                    } else {
                    // If no customers exist, create the first account
                    set(ref(database, 'Customers/' + userFname), {
                        userfname: userFname,
                        userlname: userLname,
                        password: userPassword,
                        email: userEmail,
                        phone: userPhone
                    }).then(() => {
                        alert("Account Created Successfully");
                        window.location.href = "login.html";
                    }).catch((error) => {
                        console.error("Error creating account:", error);
                    });
                    }
                }).catch((error) => {
                    console.error("Error checking account existence:", error);
                });
                });
            </script>
             <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                form.addEventListener('submit', function(event) {
                    const password = document.getElementById('userpassword').value;
                    const confirmPassword = document.getElementById('userconfirmpassword').value;
                    
                    if (password !== confirmPassword) {
                        event.preventDefault();
                        alert('Passwords do not match!');
                    }
                });
            });
            </script>
        </div>
    </div>
</body>
</html>