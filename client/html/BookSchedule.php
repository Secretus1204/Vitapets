<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/BookSchedule.css"> 
    <script src="../javascript/bookschedule.js" defer></script>
    <title>Vitapets Animal Clinic</title>
</head>

<body>
    <section class="navbar">
        <div class="navbar-container">
            <div class="brand">
                <img src="../img/logobgremove 3.png" class="navbarlogo" alt="Logo">
                <h1>VITAPETS ANIMAL CLINIC <br> AND PET SUPPLIES</h1>
            </div>
            <div class="navigation">
                <div class="contact-info">
                    <div class="location">
                    <img src="../img/location pink.png" alt="Location Icon" class="icon">
                    <span>1 Matina Aplaya Road, Talomo, <br> Davao City, 8000 Davao del Sur</span>
                    </div>
                    <div class="phone">
                    <img src="../img/telephone-call green 1.png" alt="Phone Icon" class="icon">
                    <span>+63 932 184 1256</span>
                    </div>
                </div>
                <div class="nav-row">
                    <div class="navButtons">
                        <ul>
                            <li><a href="../html/mainpage.php">Home</a></li>
                            <li><a href="../html/OurServices.php">Services</a></li>
                            <li><a href="../html/aboutUs.php">About Us</a></li>
                            <li><a href="../html/ContactUs.php">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="profile">
                        <img src="../img/right-arrow.png" alt="" class="arrow">
                        <img src="../img/profile-user.png" alt="" class="profilepic">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="booking">
        <div class="book_schedule">
            <h1>Book Schedule</h1>
        </div>
    </section>

    <section class="fillout">
        
        <div class="fillout-Container">

            <div class="fillout-storya">
                <h2>Fill out the form</h2>
                <p>We will contact you to confirm the time of your appointment.</p>
            </div>
            <div class="fillout_contents">
                <div class="FirstQ">
                    <p>How many Pets?</p>
                    <input type="number" placeholder="" class="number">
                    <button class="addinput">Add Input</button>
                </div>
                <div class="SecondQ">
                    <div class="lastname"> 
                        <p class="lahiernss">Last Name</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                    <div class="firstname"> 
                        <p class="lahiernss">First Name</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                </div>
                <div class="ThirdQ">
                    <div class="petsname"> 
                        <p class="lahiernss">Pet's Name</p>
                        <input type="text" placeholder=" " class="name">
                    </div>
                    <div class="species"> 
                        <p class="lahiernss">Species</p>
                        <select id="species" name="species">
                        <option value="dog">Dog</option>
                        <option value="cat">Cat</option>
                        <option value="bird">Bird</option>
                        <option value="rabbit">Rabbit</option>
                        <option value="goat">Goats</option>
                        <option value="rat/mouse">Rats/Mice</option>
                        <option value="fish">Fishes</option>
                        <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="gender">
                        <p class="lahiernss">Pet's Gender</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                </div>
                <div class="FourthQ">
                    <div class="age"> 
                        <p class="lahiernss">Pet's Age</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                    <div class="bday"> 
                        <p class="lahiernss">Pet's Birth Date</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                    <div class="marking"> 
                        <p class="lahiernss">Pet's Color Marking</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                </div>
                <div class="FifthQ">
                    <div class="porpose"> 
                        <p class="lahiernss">Purpose of Appointment</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                    <div class="preferred"> 
                        <p class="lahiernss">Preferred Time</p>
                        <select id="preferred" placeholder=" " name="preferred">
                            <option value="7AM-8AM">7AM-8AM</option>
                            <option value="8AM-9AM">8AM-9AM</option>
                            <option value="9AM-10AM">9AM-10AM</option>
                            <option value="10AM-11AM">10AM-11AM</option>
                            <option value="11AM-12PM">11AM-12PM</option>
                            <option value="12PM-1PM">12PM-1PM</option>
                            <option value="1PM-2PM">1PM-2PM</option>
                            <option value="2PM-3PM">2PM-3PM</option>
                            <option value="3PM-4PM">3PM-4PM</option>
                            <option value="4PM-5PM">4PM-5PM</option>
                            <option value="5PM-6PM">5PM-6PM</option>
                            <option value="6PM-7PM">6PM-7PM</option>
                        </select>
                    </div>
                    <div class="date"> 
                        <p class="lahiernss">Select Date</p>
                        <input type="date" class="date" placeholder="Date">
                    </div>
                </div>
                <div class="SixthQ"> 
                    <div class="address"> 
                        <p class="lahierns2">Email Address</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                    <div class="phone">
                        <p>Phone Number</p>
                        <input type="text" placeholder="" class="name">
                    </div>
                </div>
                <div class="details"> 
                    <p>What is your reason for your visit? (optional)</p>
                    <select id="appointments" name="appointment">
                        <option value="vaccinations">Vaccinations</option>
                        <option value="desexing procedures">Desexing procedures</option>
                        <option value="grooming">Grooming</option>
                        <option value="internal medicine">Internal Medicine</option>
                        <option value="routine surgery">Routine Surgery</option>
                        <option value="orthopedic surgery">Orthopedic Surgery</option>
                        <option value="cataract surgery">Cataract Surgery</option>
                        <option value="dental care">Dental Care</option>
                        <option value="other">Other</option>
                    </select>`
                </div>
            </div>
            <div class="submiters"><button class="submit">Submit Info</button></div>
    </section>

    <section class="ContactUS"><img src="../img/logobgremove 2.png" alt="" class="faded3">
        <div class="ContactUS-Container">
            <h1>Contact Us</h1>
            <h2>Need an appointment or want to know more?</h2>
            <p>Use the form below to send us a quick message, and we’ll get back to you as soon as possible. Prefer to talk? Feel free to call us with your questions. To book an appointment, simply click the <a href="#top">"Book Schedule"</a> button . We look forward to seeing you at VitaPets Animal Clinic in Davao City.</p>
        </div>
        <div class="ContactUS-Container2">
            <div class="ContactDetails">
                <div class="ContactDetails-column1">
                    <img src="../img/maps-and-flags.png" alt="">
                    <img src="../img/telephone.png" alt="">
                    <img src="../img/facebook 1.png" alt="">
                    <img src="../img/clock.png" alt="">
                </div>
                <div class="ContactDetails-column2">
                    <p class="abovers">1 Matina Aplaya Road, Talomo, Davao City, 8000 Davao del Sur</p>
                    <p class="next">+63 932 184 1256</p>
                    <a href="">https://www.facebook.com/vitapetsanimalclinic</a>
                    <p class="next-clock">Monday - Saturday</p>
                    <p class="under">&nbsp;&nbsp;&nbsp;&nbsp;Clinic Hours: 7:00am - 7:00pm</p>
                    <p class="next-clock">Sunday</p>
                    <p class="under">&nbsp;&nbsp;&nbsp;&nbsp;Clinic Hours: 8:00am - 5:00pm</p>
                </div>
            </div>
        </div>
        <div class="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.598048219275!2d125.56486957584926!3d7.056425516739241!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32f972ace8c4b849%3A0x6bb201b4589157fa!2sVitapets%20Animal%20Clinic%20And%20Pet%20Supplies!5e0!3m2!1sen!2sph!4v1745842073860!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <section class="footer">
        <div class="footer-container">
            <div class="logo"><img src="../img/logobgremove 4.png" alt=""></div>
            <div class="footer-icons">
                <img src="../img/location pink.png" alt="" class="pink2">
                <img src="../img/telephone-call green 1.png" alt="" class="green">
                <img src="../img/facebook skybleu.png" alt="" class="skybleu">
            </div>
            <div class="footer-details">
                <p class="footer-address">1 Matina Aplaya Road, Talomo, Davao City, 8000 Davao del Sur</p>
                <p class="footer-cp">+63 932 184 1256</p>
                <a href="http://" class="footer-fb">https://www.facebook.com/vitapetsanimalclinic</a>
            </div>
            <div class="footer-quicklinks">
                <h1>Quick Links</h1>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Our Services</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Book Schedule</a></li>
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
</body>
</html>