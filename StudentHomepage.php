<?php
session_start();
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    strtolower($_SESSION['role']) !== 'student'
) {
    echo "<script>alert('You must log in as a student to access this page.'); window.location='login.php';</script>";
    exit;
}
?>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniNest Home Page</title>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
    }

    /* Hero Section */
    .hero {
      position: relative;
      height: 400px;
      font-size: 50px;
      background-image: url('images used/findnearyourarea.jpg');
      background-size: cover;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: 1;
    }

    .hero-overlay {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .search-box {
      display: flex;
      justify-content: center;
      align-items: center;
      max-width: 600px;
      margin: 20px auto 0;
      background-color: white;
      border-radius: 30px;
      overflow: hidden;
      padding: 10px 20px;
    }

    .search-box input {
      border: none;
      outline: none;
      flex: 1;
      padding: 10px;
      font-size: 16px;
    }

    .search-box button {
      background: none;
      border: none;
      cursor: pointer;
      font-size: 20px;
    }

    /* Property Types */
    .property-types {
      display: flex;
      justify-content: center;
      gap: 30px;
      padding: 40px 20px;
    }

    .property-card {
      text-align: center;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 18px rgba(60, 30, 7, 0.13);
      transition: box-shadow 0.2s, transform 0.2s;
      padding: 18px 10px 22px 10px;
    }

    .property-card:hover {
      box-shadow: 0 8px 32px rgba(60, 30, 7, 0.18);
      transform: translateY(-6px) scale(1.03);
    }

    .property-card img {
      width: 250px;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
    }

    .property-card button {
   display: inline-block;
    margin-top: 10px;
   background-color: white;
   border: none;
   padding: 10px 20px;
  border-radius: 10px;
  font-weight: bold;
  color: #3B1E07;
  cursor: pointer;
  text-decoration: none; 
}
   .property-button {
  display: inline-block;
  margin-top: 10px;
  background-color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: bold;
  color: #3B1E07;
  cursor: pointer;
  text-decoration: none !important;
  font-family: inherit;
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
    <a href="StudentHomepage.php">HOME</a>
    <a href="listingpage.php">PROPERTIES</a>
    <a href="reservationStatus.php">RESERVATION</a>
  </div>
  <div class="rightsection">
  <div class="profile-dropdown">
    <div class="profile-icon" tabindex="0" style="font-size: 1.6em; display: flex; align-items: center; justify-content: center;">
      👤
    </div>
    <div class="dropdown-content">
      <a href="Profile.php">My Profile</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>
</div>
</div>

  <!-- Hero Section -->
  <div class="hero">
    <div class="hero-overlay">
      <h1>Where comfort begins</h1>
      <form class="search-box" action="listingpage.php" method="get" style="max-width:600px;margin:20px auto 0;background-color:white;border-radius:30px;overflow:hidden;padding:10px 20px;display:flex;justify-content:center;align-items:center;">
        <input type="text" name="search" placeholder="Enter property name ..." id="searchInput" style="border:none;outline:none;flex:1;padding:10px;font-size:16px;">
        <button type="submit" style="background:none;border:none;cursor:pointer;font-size:20px;">🔍</button>
      </form>
    </div>
  </div>

  <!-- Property Type Cards -->
  <div class="property-types">
    <div class="property-card">
      <img src="images used/apartmenthome.jpeg" alt="Apartment">
      <br>
      <a href="listingpage.php?type=Apartment" class="property-button">APARTMENTS</a>
    </div>
    <div class="property-card">
      <img src="images used/landedhousehome.jpeg" alt="Landed Property">
      <br>
      <a href="listingpage.php?type=Landed House" class="property-button">LANDED PROPERTY</a>
    </div>
    <div class="property-card">
      <img src="images used/roomhome.jpeg" alt="Room">
      <br>
      <a href="listingpage.php?type=Room" class="property-button">ROOM</a>
    </div>
  </div>

  <script>
    function handleSearch() {
      const keyword = document.getElementById('searchInput').value;
      alert("You searched for: " + keyword);
      // You can later replace this with actual search logic or redirect
    }
  </script>
  <script>
document.addEventListener('DOMContentLoaded', function() {
  const profileDropdown = document.querySelector('.profile-dropdown');
  const profileIcon = document.querySelector('.profile-icon');
  const dropdownContent = document.querySelector('.dropdown-content');

  if (profileIcon && dropdownContent && profileDropdown) {
    profileIcon.addEventListener('click', function(e) {
      e.stopPropagation();
      dropdownContent.classList.toggle('open');
    });

    document.addEventListener('click', function() {
      dropdownContent.classList.remove('open');
    });

    dropdownContent.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }
});
</script>

</body>
</html>
