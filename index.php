
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>बाठो खलासी</title>
<meta name="keywords" content="Smart Conductor Service Across Kathmandu">
<meta name="description" content="बाठो खलासी is a basic conductor service emphasized for the Kathmandu Valley which solves the major problem of transportation.">
<link rel="stylesheet" href="assets/css/1.css">
</head>
<body>
    <header>
        <div class="container"></div>
    <div class="header-logo">
        <div class="logo-extended">
        <h1> <i class="fa-solid fa-robot"></i>बाठो खलासी</h1>
        </div>
        <div class="logo-extended">
            <nav id="first-navigation-bar">
                <ul id="unordered-list">
                    <li><a href="#introductory-section"><i class="fa-solid fa-house"></i>Home</a></li>
                    <li><a href="profile.php"><i class="fa-solid fa-user"></i>Profile</a></li>
                    <li> <a href="fare.php"><i class="fa-solid fa-money-bill"></i>Fare Process</a></li>
                    <li><a href="route.php"> <i class="fa-solid fa-route"></i>Routes</a></li>

                </ul>
            </nav>
        </div>
    </div>
</div>
    </header>
    <section class="first-section">
        <div class="container">
            <div id="introductory-section">
                <div class="hero-content">
                   <h2>Welcome to Kathmandu!</h2>
<p>
    <strong>Baatho Khalasi</strong> is Nepal’s first real-time transportation system that helps to modernize and prevent the problems existing today in public transportation in the Kathmandu Valley. <br><br>
    
    It ensures that ticket booking is accessible to passengers at transparent prices without any fee. Passengers can get the most accurate real-time data of bus seat availability from the list of operators.
</p>
<button id="routing-bottom" onclick="window.location.href='route.php'">View Our Routes <i class="fa-solid fa-arrow-right"></i></button>
</div>
</div>
</div>

</section>
<section class="second-section">
    <div class="container">
        <h3 class="section-title">Our Features</h3>
        <div class="characterstics-div">
            <div class="div-members">
               <div class="feature-icon"><i class="fa-solid fa-location-crosshairs"></i></div>
               <h2>GPS Tracking</h2>
               <p>This system uses GPS devices installed in public vehicles to track their speed, location, and direction in real time</p>
            </div>
            <div class="div-members">
                <div class="feature-icon"><i class="fa-solid fa-route"></i></div>
                <h2>Optimized Method</h2>
                <p>This system uses advanced algorithms based on real-time data to optimize data for passengers of public buses, which helps to know the current position of the bus.</p>
            </div>
            <div class="div-members">
                <div class="feature-icon"><i class="fa-solid fa-qrcode"></i></div>
                <h2>Fare Calculation</h2>
                <p>This system uses smart online transactions such as QR codes and smart bus cards to automatically collect fares based on entry and destination for public buses.</p>
            </div>
        </div>
    </div>
    </section>
    <section id="contact" style="margin-top:20px;">
        <h2 class="section-title">Contact Us</h2>
        <div class="container">
            <form id="contact-grid">
                  <div class="input-group">
                      <label for="first_name">First Name </label>
                      <input type="text" id="first_name" placeholder="John">
                  </div>
                  <div class="input-group">
                      <label for="last_name">Last Name</label>
                      <input type="text" id="last_name" placeholder="Doe">
                  </div>
                  <div class="input-group full-width">
                      <label for="email_address">Email Address</label>
                      <input type="email" id="email_address" placeholder="john.doe@example.com">
                  </div>
                  <div class="input-group full-width">
                      <label for="phone_number">Phone Number</label>
                      <input type="text" id="phone_number" placeholder="98XXXXXXXX">
                  </div>
                  <div class="input-group full-width">
                      <label for="msg">Message</label>
                      <textarea id="msg" rows="4" placeholder="Enter your message here..."></textarea>
                  </div>
                  <div class="full-width">
                    <button id="submit" type="button">Submit <i class="fa-solid fa-paper-plane"></i></button>
                  </div> 
            </form>  
        </div>
    </section>
    <section id="fourth-section">
        <div class="container">
            <div class="footer">
               
                <div class="footer-same">
                    <h4 style="font-size: 30px; margin-bottom: 10px;">About </h4>
                    <nav id="second-navigation">
                        <ul id="second-unordered-list">
                            <li><a href="#introductory-section">About Us </a> </li>
                            <li><a href="#">Reviews</a></li>
                            <li><a href="#contact">FAQs</a></li>
                            <li><a href="#contact">Contact Us </a></li>
                        </ul>
                    </nav>
                 </div>
                <div class="footer-same ">
                    <h4 style="font-size: 30px; margin-bottom: 10px;">TOP ROUTES</h4>
                        <ul id="third-unordered-list">
                            <li>Ring Road</li>
                            <li>Ratnapark-Suryabinayak</li>
                            <li>Airport-Thankot</li>
                        </ul>
                </div> 
                <div class="footer-same ">
                    <h4 style="font-size: 30px; margin-bottom: 10px;">Connect With Us </h4>
                    <ul id="fourth-unordered-list">
                        <li><a href="https://facebook.com"> <i class="fa-brands fa-facebook"></i>Facebook</a></li>
                        <li><a href="https://instagram.com"> <i class="fa-brands fa-instagram"></i>Instagram</a></li>
                        <li><a href="https://whatsapp.com"> <i class="fa-brands fa-whatsapp"></i>Whatsapp</a></li>
                        <li><a href="https://linkedin.com"> <i class="fa-brands fa-linkedin"></i>LinkedIn</a></li>
                    </ul>
                </div> 
           
        
        <div class="footer-same ">
            <h4 style="font-size: 30px; margin-bottom: 10px;">24X7 Support</h4>
            <nav>
                <ul id="fifth-unordered-list">
                    <li><a href="tel:9742361454">9761662923</a></li>
                    <li><a href="mailto:bibasghimire0123@gmail.com">bibasghimire0123@gmail.com</a></li>
                </ul>
            </nav>
        </div>
    </div>
        </div>
        <hr>
        <div id="footer-extended">2026 © All Rights Reserved. | By <a href="">Team Taranath And shree :-</a></div>
    </section> 
    
    <script src="https://kit.fontawesome.com/51aea86cd7.js" crossorigin="anonymous"></script>
</body>
</html>