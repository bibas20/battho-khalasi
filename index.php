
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
                    <h2>काठमाडौंमा स्वागत छ!</h2>
                    <p>
                        <strong>बाठो खलासी</strong> नेपालको पहिलो वास्तविक समय यातायात प्रणाली हो जसले आजकल काठमाडौं उपत्यकामा विद्यमान सार्वजनिक यातायातको समस्याहरूलाई नवीकरण र रोकथाम गर्न मद्दत गर्दछ। <br><br>
                        यसले टिकट बुकिङ कुनै पनि शुल्क बिना पारदर्शी मूल्यमा यात्रुहरूका लागि पहुँचयोग्य हुने सुनिश्चित गर्दछ। यात्रुहरूले अपरेटरहरूको सूचीबाट बस सिट उपलब्धताको सबैभन्दा सटीक वास्तविक समय डाटा प्राप्त गर्न सक्छन्।
                    </p>
                    <button id="routing-bottom" onclick="window.location.href='route.php'">हाम्रा रुटहरू हेर्नुहोस् <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
            </div>
        
    </section>
    <section class="second-section">
        <div class="container">
            <h3 class="section-title">हाम्रा विशेषताहरू</h3>
            <div class="characterstics-div">
                <div class="div-members">
                   <div class="feature-icon"><i class="fa-solid fa-location-crosshairs"></i></div>
                   <h2>जीपीएस ट्र्याकिङ</h2>
                   <p>यो प्रणालीले सार्वजनिक सवारी साधनहरूमा जडान गरिएका GPS यन्त्रहरू प्रयोग गरी वास्तविक समयमा तिनीहरूको गति, स्थान र दिशा ट्र्याक गर्दछ</p>
                </div>
                <div class="div-members">
                    <div class="feature-icon"><i class="fa-solid fa-route"></i></div>
                    <h2>अनुकूलित तरिका</h2>
                    <p>यस प्रणालीले वास्तविक-समय डाटामा आधारित सार्वजनिक बसहरूको यात्रुहरूको लागि डाटा अप्टिमाइज गर्न उन्नत एल्गोरिथ्म प्रयोग गर्दछ जसले बसको हालको स्थिति जान्न मद्दत गर्दछ।</p>
                </div>
                <div class="div-members">
                    <div class="feature-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <h2>भाडा संकलन</h2>
                    <p>यो प्रणालीले स्मार्ट अनलाइन लेनदेन जस्तै QR कोड, स्मार्ट बस कार्ड स्वचालित रूपमा सार्वजनिक बसहरूको लागि प्रवेश गन्तव्यमा आधारित भाडा सङ्कलन प्रयोग गर्दछ।</p>
                </div>
            </div>
        </div>
    </section>
    <section id="contact" style="margin-top:20px;">
        <h2 class="section-title">सम्पर्क गर्नुहोस</h2>
        <div class="container">
            <form id="contact-grid">
                  <div class="input-group">
                      <label for="first_name">पहिलो नाम</label>
                      <input type="text" id="first_name" placeholder="John">
                  </div>
                  <div class="input-group">
                      <label for="last_name">थर</label>
                      <input type="text" id="last_name" placeholder="Doe">
                  </div>
                  <div class="input-group full-width">
                      <label for="email_address">इ - मेल ठेगाना</label>
                      <input type="email" id="email_address" placeholder="john.doe@example.com">
                  </div>
                  <div class="input-group full-width">
                      <label for="phone_number">फोन नम्बर</label>
                      <input type="text" id="phone_number" placeholder="98XXXXXXXX">
                  </div>
                  <div class="input-group full-width">
                      <label for="msg">सन्देश</label>
                      <textarea id="msg" rows="4" placeholder="तपाईंको सन्देश यहाँ लेख्नुहोस्..."></textarea>
                  </div>
                  <div class="full-width">
                    <button id="submit" type="button">पेश गर्नुहोस् <i class="fa-solid fa-paper-plane"></i></button>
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