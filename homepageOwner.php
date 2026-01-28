<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simulate session for testing purposes
$ownerName = $_SESSION['ownerName'] ?? "house owner";

// Debug: Check what's in the session
error_log("Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET'));
error_log("Session role: '" . ($_SESSION['role'] ?? 'NOT SET') . "'");
error_log("Lowercase role: '" . (isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'NOT SET') . "'");

// Check if user is logged in as house owner
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    strtolower($_SESSION['role']) !== 'house owner'
) {
    echo "<script>alert('You must log in as a house owner to access this page. Current role: " . ($_SESSION['role'] ?? 'NOT SET') . "'); window.location='login.php';</script>";
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "uninest", 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get owner ID from session
$ownerId = $_SESSION['user_id'];

// Count total houses for this owner only
$houseResult = $conn->query("SELECT COUNT(*) AS total FROM Property WHERE owner_id = $ownerId");
$totalHouses = $houseResult ? $houseResult->fetch_assoc()['total'] : 0;

// Count pending reservations for this owner's houses
$reservationResult = $conn->query(
    "SELECT COUNT(*) AS total FROM Reservation r
     JOIN Property h ON r.property_id = h.property_id
     WHERE h.owner_id = $ownerId AND r.reservation_status = 'PENDING'"
);
$pendingReservations = $reservationResult ? $reservationResult->fetch_assoc()['total'] : 0;

// Count total reports (if you have a reports table, else just show '-')
$reportResult = $conn->query("SELECT COUNT(*) AS total FROM feedback WHERE property_id IN (SELECT property_id FROM Property WHERE owner_id = $ownerId)");
$totalReports = $reportResult ? $reportResult->fetch_assoc()['total'] : '-';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniNest Owner Dashboard</title>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
  <style>

     body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
    }
    
    .container {
      display: flex;
    }
    .sidebar {
      width: 220px;
      background-color: #5d3d3d; /* brown */
      color: white;
      height: 100vh;
      padding-top: 30px;
    }
    .sidebar a {
      display: block;
      padding: 15px 25px;
      text-decoration: none;
      color: white; /* white font */
      font-weight: bold;
      border-left: 4px solid transparent;
      border-radius: 7px;
      letter-spacing: 0.5px;
      font-size: 1.08rem;
      transition: background 0.2s, border-left 0.2s, color 0.2s, box-shadow 0.2s, transform 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #cd9d91;
      color: #fff;
      box-shadow: 0 4px 16px rgba(60, 30, 7, 0.18); /* timbul effect */
      border-left: 4px solid #fff8e2;
      transform: translateY(-2px) scale(1.04);
    }
    .main-content {
      flex: 1;
      padding: 40px;
    }
    .main-content h2 {
      color: #5d3d3d;
    }
    .cards {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 30px;
    }
    .card {
      flex: 1 1 200px;
      background: white;
      border-radius: 10px;
      padding: 25px;
      box-shadow: 2px 2px 12px rgba(0,0,0,0.1);
      text-align: center;
      transition: 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      background-color: #fff4ec;
    }
    .card a {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #3b1e07;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <nav class="navibar">
    <div class="branding img">
      <img src="images used/uninestlogo.png" alt="UniNest Logo" />
      <span class="brand-name">UniNest</span>
    </div>
    <!-- Profile Dropdown Start -->
    <div class="profile-dropdown">
      <div class="profile-icon" tabindex="0" style="font-size: 1.6em; display: flex; align-items: center; justify-content: center;">
        👤
      </div>
      <div class="dropdown-content">
        <a href="Profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>
    <!-- Profile Dropdown End -->
  </nav>

  <div class="container">
    <div class="sidebar">
      <a href="homepageOwner.php">HOME</a>
      <a href="addNew.php">ADD PROPERTY</a>
      <a href="houselistingOwner.php">PROPERTIES</a>
      <a href="reservationOwner.php">RESERVATIONS</a>
      <a href="tenants.php">TENANTS</a>
      <a href="report.php">ANALYTICS</a>
    </div>

    <div class="main-content">
      <h2>Dashboard Overview</h2>
      <div class="cards">
        <div class="card">
          <h3>Total Properties</h3>
          <p><strong><?= $totalHouses ?></strong></p>
          <a href="houselistingOwner.php">View Properties</a>
        </div>
        <div class="card">
          <h3>Pending Reservations</h3>
          <p><strong><?= $pendingReservations ?></strong></p>
          <a href="reservationOwner.php">Check Now</a>
        </div>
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
