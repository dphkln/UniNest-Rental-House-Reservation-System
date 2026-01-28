<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
  <title>UniNest - Home</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      font-size: 18px;
      background: #fffdf8;
      color: #3B1E07;
    }

    .hero {
      height: 400px;
      background: url('images used/index.jpg') center/cover no-repeat;
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .about-btn {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      background-color: white;
      border: none;
      border-radius: 30px;
      padding: 12px 32px;
      font-weight: bold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      font-size: 20px;
    }

    .section {
      padding: 60px 40px;
      text-align: center;
    }

    .section h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #5d3d3d;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    .feature-card {
      background:rgb(255, 255, 255);
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }

    .feature-card:hover {
      transform: translateY(-5px);
    }

    .feature-card img {
      width: 60px;
      margin-bottom: 10px;
    }

    .feature-card h3 {
      margin-bottom: 10px;
      font-size: 15px;
    }

    .why-section {
      background: linear-gradient(to right, #fff3e6, #f9d8c4);
      border-top-left-radius: 80px;
      border-bottom-right-radius: 80px;
    }

    .hero-logo {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -60%);
      width: 120px; /* Adjust size as needed */
      height: auto;
      z-index: 2;
      opacity: 0.95;
      filter: drop-shadow(0 2px 8px rgba(0,0,0,0.12));
    }
  </style>
</head>
<body>

  <div class="navibar">
  <div class="branding img">
    <img src="images used/uninestlogo.png" alt="UniNest Logo">
    <p class="brand-name">UniNest</p>
  </div>
  <div class="navlinks">
    <a href="login.php">HOME</a>
    <a href="login.php">HOUSES</a>
    <a href="login.php">RESERVATION</a>
  </div>
  <div class="rightsection">
    <div class="profile-dropdown">
      <div class="profile-icon" tabindex="0" style="font-size: 1.6em; display: flex; align-items: center; justify-content: center;">
        👤
      </div>
      <div class="dropdown-content">
        <a href="login.php">My Profile</a>
        <a href="login.php">Logout</a>
      </div>
    </div>
  </div>
</div>

  <!-- Hero Section -->
  <div class="hero">
    <button class="about-btn">ABOUT US</button>
  </div>

  <div class="section why-section">
    <h2>What is UniNest?</h2>
    <p>UniNest is your go-to platform for student accommodation. Whether you're looking for affordable, nearby rental units or want to connect with trusted property owners, we've got you covered.</p>

    <div class="features">
      <div class="feature-card">
        <img src="index.php images/smartSearch.png" alt="Search">
        <h3>Smart Search</h3>
        <p>Find nearby rental houses tailored to your budget and needs.</p>
      </div>
      <div class="feature-card">
        <img src="index.php images/reviews.png" alt="Reviews">
        <h3>Reviews</h3>
        <p>Read and share reviews from fellow students about their experiences.</p>
      </div>
    </div>

    <h2>Why Choose UniNest?</h2>
    <p>We believe in making student housing simple, safe, and efficient.</p>
    <div class="features">
      <div class="feature-card">
        <img src="index.php images/listings.png" alt="Listings">
        <h3>Trusted Listings</h3>
        <p>All properties are verified to ensure a safe rental experience.</p>
      </div>
      <div class="feature-card">
        <img src="index.php images/userfriendly.png" alt="Easy to Use">
        <h3>Easy to Use</h3>
        <p>Our user-friendly interface helps you navigate and book with ease.</p>
      </div>
    </div>
  </div>
<script>
    // Profile dropdown toggle
document.addEventListener('DOMContentLoaded', function() {
  const profileDropdown = document.querySelector('.profile-dropdown');
  const profileIcon = document.querySelector('.profile-icon');
  const dropdownContent = document.querySelector('.dropdown-content');

  if (profileIcon && dropdownContent && profileDropdown) {
    profileIcon.addEventListener('click', function(e) {
      e.stopPropagation();
      dropdownContent.classList.toggle('open');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
      dropdownContent.classList.remove('open');
    });

    // Prevent dropdown from closing when clicking inside it
    dropdownContent.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }
});
  </script>
</body>
</html>
