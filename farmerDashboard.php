<?php
session_start();

// Use a default profile picture if none is set
$profile_picture = $_SESSION['user']['profile_picture'] ?? 'default.png';
$farmer_name = $_SESSION['user']['name'] ?? 'Farmer';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Farmer Helps Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="farmerDashboard.css" />
  <style>
    html {
      scroll-behavior: smooth;
    }
    .lang-selector {
      position: fixed;
      top: 100px;
      left: 1px;
      z-index: 1000;
    }
    .lang-selector button {
      background-color: #62f762;
      color: rgb(5, 5, 5);
      margin-left: 5px;
      padding: 5px 10px;
      border-radius: 4px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
    }

    .chat-icon {
  font-size: 20px;
  margin-left: 15px;
  color:rgb(250, 250, 250);
  
  text-decoration: none;
  background:rgb(3, 63, 3);
  padding: 10px 12px;
  border-radius: 50%;
  transition: background 0.3s ease;
}

.chat-icon:hover {
  background: #b2dfdb;
}

   
.profile-area {
  position: relative;
  margin-left: 20px;
  display: flex;
  align-items: center;
}

.profile-pic {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  object-fit: cover;
  cursor: pointer;
  border: 2px solid #ccc;
  transition: box-shadow 0.3s ease, transform 0.2s ease;
}

.profile-pic:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  transform: scale(1.05);
}

.profile-menu {
  display: none;
  position: absolute;
  top: 52px;
  right: 0;
  background-color: #fff;
  border-radius: 10px;
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
  overflow: hidden;
  min-width: 180px;
  z-index: 1000;
}

.profile-menu a {
  display: block;
  padding: 12px 18px;
  color: #333;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.3s ease;
}

.profile-menu a:hover {
  background-color: #f1f1f1;
  color: #000;
}

.profile-menu::before {
  content: '';
  position: absolute;
  top: -8px;
  right: 18px;
  width: 16px;
  height: 16px;
  background: white;
  transform: rotate(45deg);
  box-shadow: -1px -1px 1px rgba(0, 0, 0, 0.1);
  z-index: -1;
}


  </style>
</head>
<body>

  <!--language Switch -->
  <div class="lang-selector">
    <button class="lang-switch" data-lang="en">🇺🇸 English</button>
    <button class="lang-switch" data-lang="si">🇱🇰 Sinhala</button>
  </div>

  <!--Navigation Bar -->
<header class="navbar">
  <div class="container">
    <div class="logo-box">
      <img src="logo.png" alt="Farmer Helps Logo" class="logo" />
      <span class="brand-name">Farmer Helps</span>
    </div>

    <nav>
      <ul class="nav-links">
        <li><a href="#home" data-key="nav_home">Home</a></li>
        <li><a href="#services" data-key="nav_services">Service</a></li>
        <li><a href="#about" data-key="nav_about">About Us</a></li>
        <li><a href="#contact" data-key="nav_contact">Contact Us</a></li>
      </ul>
    </nav>

    <!-- Chat Icon -->
    <a href="chat.php" class="chat-icon" title="Messages">
      <i class="fas fa-comments"></i>
    </a>

    <!--Profile Icon -->
    <div class="profile-area">
      <img src="uploads/<?= htmlspecialchars($profile_picture) ?>?v=<?= time() ?>" alt="Profile" class="profile-pic" id="profilePic">
      <div class="profile-menu" id="profileMenu">
        <a href="farmerProfile.php">👤 Edit Profile</a>
        <a href="logout.php">🚪 Logout</a>
      </div>
    </div>
  </div>
</header>


    
  

  <!--Welcome Section -->
  <section id="home" class="dashboard fullscreen-section">
    <h1 data-key="welcome">Welcome, <?= htmlspecialchars($farmer_name) ?>!</h1>
    <h2 data-key="subtitle">Empowering Farmers for a Better Tomorrow 🌱</h2>
  </section>

  <!--Services -->
  <section id="services" class="services fullscreen-section">
    <h2 data-key="services_title">Our Services</h2>
    <div class="card-container">
      <div class="card">
        <img src="crop.png" alt="Crop Guide">
        <h3 data-key="crop_guide">Crop Guide</h3>
        <p data-key="crop_desc">Step-by-step cultivation instructions tailored to Sri Lankan farming conditions.</p>
        <a href="crop-guide.php" class="card-btn" data-key="view_guide">View Guide</a>
      </div>
      <div class="card">
        <img src="market.png" alt="Market Prices">
        <h3 data-key="market_price">Market Price</h3>
        <p data-key="market_desc">Stay updated on the latest crop prices to sell at the best value.</p>
        <a href="farmer_market_price.php" class="card-btn" data-key="check_prices">Check Prices</a>
      </div>
      <div class="card">
        <img src="goverment.png" alt="Subsidies">
        <h3 data-key="gov_subsidies">Government Subsidies</h3>
        <p data-key="subsidies_desc">Know what subsidies are available and how to apply for them easily.</p>
        <a href="subsidies.html" class="card-btn" data-key="learn_more">Learn More</a>
      </div>
      <div class="card">
        <img src="tech.png" alt="New Tech">
        <h3 data-key="new_tech">New Technology</h3>
        <p data-key="tech_desc">Learn about modern tools and technology in smart agriculture.</p>
        <a href="technology.html" class="card-btn" data-key="explore_tech">Explore Tech</a>
      </div>
     
    </div>
  </section>

  <!--About Us -->
  <section id="about" class="info-section alt fullscreen-section">
    <h2 data-key="about_title">About Us</h2>
    <img src="6.jpg" alt="">
    <p data-key="about_desc">Our goal at Farmer Helps is to empower and assist farmers by giving them access to trustworthy data, tools, and resources to enhance their farming methods. Farmer Helps is here to make farming simpler, more efficient, and more sustainable, regardless of your level of experience.</p>
  </section>

  <!--Contact -->
  <section id="contact" class="contact-section">
    <h2 class="contact-title" data-key="contact_title">CONTACT US</h2>
    <div class="contact-container">
      <div class="contact-image">
        <img src="cont1.gif" alt="Contact Illustration" />
      </div>
      <div class="contact-form">
        <h3 data-key="contact_form_title">Send Us A Message</h3>
        <form action="contact.php" method="POST">
          <input type="text" name="name" placeholder="Name (නම)" required />
          <input type="email" name="email" placeholder="Email (විද්‍යුත් තැපෑල)" required />
          <input type="number" name="phone" placeholder="Phone Number (දුරකථන අංකය)" required />
          <textarea name="message" placeholder="Message (පණිවිඩය)" rows="5" required></textarea>
          <button type="submit" data-key="send_message">SEND MESSAGE</button>
        </form>
      </div>
    </div>

    <div class="footer-info">
      <div class="footer-column">
        <h4 data-key="find_us">FIND US HERE</h4>
        <p data-key="extra_info">This is our additional information for you...</p>
        <div class="social-icons">
          <i class="fab fa-facebook-f"></i>
          <i class="fab fa-twitter"></i>
          <i class="fab fa-instagram"></i>
          <i class="fab fa-whatsapp"></i>
          <i class="fas fa-paper-plane"></i>
        </div>
      </div>
      <div class="footer-column">
        <h4 data-key="contact_label">Contact Us</h4>
        <p>0255785988</p>
        <p>Farmerhelp@Gmail.Com</p>
      </div>
      <div class="footer-column">
        <h4 data-key="localizations">Localizations</h4>
        <p>No 22, Puttalam Road,<br>Pandulagama,<br>Anuradhapura</p>
      </div>
    </div>

    <div class="footer-bottom">
      <p data-key="created_by">Created By <span>ATI STUDENT</span> | All Rights Are Reserved!</p>
    </div>
  </section>

  <script src="translate.js"></script>
  <script>
    const profilePic = document.getElementById("profilePic");
    const profileMenu = document.getElementById("profileMenu");

    profilePic.addEventListener("click", () => {
      profileMenu.style.display = profileMenu.style.display === "block" ? "none" : "block";
    });

    window.addEventListener("click", function (e) {
      if (!profilePic.contains(e.target) && !profileMenu.contains(e.target)) {
        profileMenu.style.display = "none";
      }
    });
  </script>
</body>
</html>
