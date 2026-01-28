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
<?php
require_once "dbconn.php";



// Get property ID and tab selection from URL
$propertyId = $_GET['id'] ?? null;
$tab = $_GET['tab'] ?? 'description';

if (!$propertyId) {
  die("Property not found.");
}

// Fetch property from Property and PropertyDetails tables
$sql = "SELECT h.*, d.furnished, d.num_rooms, d.num_bathrooms, d.description AS details_description, d.map_link
        FROM Property h
        LEFT JOIN PropertyDetails d ON h.property_id = d.property_id
        WHERE h.property_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $propertyId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
  die("Property not found.");
}
$property = $result->fetch_assoc();
$stmt->close();

// Fetch owner username
$ownerUsername = '';
$ownerId = $property['owner_id'];
$ownerStmt = $conn->prepare("SELECT username FROM users WHERE user_id = ?");
$ownerStmt->bind_param("i", $ownerId);
$ownerStmt->execute();
$ownerResult = $ownerStmt->get_result();
if ($ownerResult && $ownerResult->num_rows > 0) {
    $ownerRow = $ownerResult->fetch_assoc();
    $ownerUsername = $ownerRow['username'];
}
$ownerStmt->close();

// Debug: Show ownerId and ownerUsername
// Remove or comment out after checking
// echo "Owner ID: $ownerId, Owner Username: $ownerUsername";

// Fetch cost info for this house
$costSql = "SELECT * FROM Cost WHERE property_id = ?";
$costStmt = $conn->prepare($costSql);
$costStmt->bind_param("i", $propertyId);
$costStmt->execute();
$costResult = $costStmt->get_result();
$cost = $costResult->fetch_assoc();
$costStmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($property['property_name']) ?></title>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
  <style>
    /* Only your page-specific styles here, NOT navbar styles */
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
    }

    .subnav {
       background-color: #fff5f2;
       display: flex;
       justify-content: center;
       padding: 10px 0;
       gap: 30px;
    }

    .branding {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .branding img {
      height: 40px;
    }
    .brand-name {
      font-size: 20px;
      font-weight: bold;
      color: #3B1E07;
    }

    .subnav a {
      text-decoration: none;
      color: #3B1E07;
      font-weight: bold;
      padding: 8px 16px;
      border-radius: 20px;
      transition: background-color 0.3s;
    }

    .subnav a:hover {
      background-color: #ffe7db;
    }

    .navlinks {
      display: flex;
      gap: 40px;
    }
    .navlinks a {
      text-decoration: none;
      color: #3B1E07;
      font-weight: bold;
    }
    .rightsection {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .searchbar {
      background-color: white;
      border-radius: 30px;
      padding: 5px 15px;
      display: flex;
      align-items: center;
    }
    .searchbar input {
      border: none;
      outline: none;
      padding: 5px;
    }
    .icon {
      display: flex;
      gap: 10px;
    }
    .iconcircle {
      width: 40px;
      height: 40px;
      border: 2px solid #5c3c59;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 18px;
      cursor: pointer;
    }

    .main-content, .main-container {
      display: flex;
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      gap: 30px;
    }
	
	.property-img {
  width: 100%;
  max-height: 350px;
  object-fit: cover;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}


    .left-section {
      flex: 2;
    }

    .info-box {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .right-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    h2 {
      margin-bottom: 20px;
      color: #3B1E07;
    }

    ul {
      padding-left: 18px;
      line-height: 1.8;
    }

    .right-section a {
  text-decoration: none;
  padding: 12px 16px;
  border-radius: 8px;
  text-align: center;
  font-weight: bold;
  transition: background 0.3s;
  font-size: 15px;
  background-color: #f2f2f2;
  color: black;
  border: none;

  /* Added styles for equal width */
  width: 100%;
  display: inline-block;
  box-sizing: border-box;
}


    .btn-default {
      background-color: #fff7e0;   /* Use your navbar's beige color */
      color: #3B1E07;
      border: none;
      font-weight: bold;
      border-radius: 8px;
      padding: 12px 16px;
      text-align: center;
      transition: background 0.3s, color 0.3s;
      font-size: 15px;
      width: 100%;
      display: inline-block;
      box-sizing: border-box;
    }

    .btn-default:hover {
      background-color: #ffe7db;   /* Slightly darker beige for hover */
      color: #3B1E07;
    }

    .property-img {
      max-width: 100%;
      border-radius: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }

    .total-row td {
      font-weight: bold;
    }

    .status-pill {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 12px;
      font-weight: bold;
      color: white;
      text-align: center;
      width: 100px;
    }

    .status-pill.rented {
      background-color: #e74c3c; /* Red for rented */
    }

    .status-pill.available {
      background-color: #2ecc71; /* Green for available */
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navibar">
  <div class="branding">
    <img src="images used/uninestlogo.png" alt="UniNest Logo">
    <p class="brand-name">UniNest</p>
  </div>
  <div class="navlinks">
    <a href="StudentHomepage.php">HOME</a>
    <a href="listingpage.php">HOUSES</a>
    <a href="reservationStatus.php">RESERVATION</a>
  </div>
  <div class="rightsection">
    <form action="listingpage.php" method="get" class="searchbar" style="margin:0;">
  <input
    type="text"
    name="search"
    placeholder="Search houses..."
    value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
    style="border:none; outline:none; padding:5px; background:transparent;"
  >
  <button type="submit" style="background:none; border:none; cursor:pointer; font-size:1.1em;">🔍</button>
</form>
    <!-- Profile Dropdown Start -->
    <div class="profile-dropdown">
      <div class="profile-icon" tabindex="0" style="font-size: 1.6em; display: flex; align-items: center; justify-content: center;">
        👤
      </div>
      <div class="dropdown-content">
        <a href="Profile.php">My Profile</a>
        <a href="login.php">Logout</a>
      </div>
    </div>
    <!-- Profile Dropdown End -->
  </div>
</div>

<?php if ($tab == 'description'): ?>
  <div class="main-content">
    <div class="left-section">
      <div class="info-box">
        <!-- Move subnav here -->
        <div class="subnav" style="margin-bottom: 18px;">



        <a href="?id=<?= urlencode($propertyId) ?>&tab=description" <?= $tab == 'description' ? 'style="background-color:#ffe7db;"' : '' ?>>DESCRIPTION</a>
          <a href="?id=<?= urlencode($propertyId) ?>&tab=location" <?= $tab == 'location' ? 'style="background-color:#ffe7db;"' : '' ?>>LOCATION</a>
          <a href="?id=<?= urlencode($propertyId) ?>&tab=rental" <?= $tab == 'rental' ? 'style="background-color:#ffe7db;"' : '' ?>>RENTAL & DEPOSIT</a>
        </div>
        <h2><?= htmlspecialchars($property['property_name']) ?></h2>
        <img src="uploads/<?= htmlspecialchars($property['main_image']) ?>" alt="<?= htmlspecialchars($property['property_name']) ?>" class="property-img">
        <ul>
          <li><strong>Address:</strong> <?= htmlspecialchars($property['address']) ?></li>
          <li><strong>Residential Type:</strong> <?= htmlspecialchars($property['residential_type']) ?></li>
          <li><strong>Furnished:</strong> <?= htmlspecialchars($property['furnished']) ?></li>
          <li><strong>Number of Rooms:</strong> <?= htmlspecialchars($property['num_rooms']) ?></li>
          <li><strong>Number of Bathrooms:</strong> <?= htmlspecialchars($property['num_bathrooms']) ?></li>
          <li><strong>Description:</strong> <?= htmlspecialchars($property['details_description']) ?></li>
          <li><strong>Price:</strong> RM <?= number_format($property['price'], 2) ?> /month</li>
        </ul>
      </div>
    </div>
    <div class="right-section" style="width: 220px;">
      <?php if ($property['status'] === 'rented'): ?>
        <button onclick="alert('Sorry, this property is already rented and cannot be reserved.')" class="btn btn-default" style="background-color: #f8d7da; color: #721c24; cursor: not-allowed;">PROPERTY RENTED - UNAVAILABLE</button>
      <?php else: ?>
        <a href="reservationForm.php?property_id=<?= urlencode($property['property_id']) ?>" class="btn btn-default">RESERVE NOW</a>
      <?php endif; ?>
      <a href="feedback.php?property_id=<?= urlencode($property['property_id']) ?>" class="btn btn-default">FEEDBACK</a>
      <a href="#" class="btn-default">LISTING STATUS: <?= htmlspecialchars($property['status']) ?></a>
      <?php if ($property['status'] === 'rented'): ?>
    <span class="status-pill rented">Rented</span>
<?php endif; ?>
    </div>
  </div>

<?php elseif ($tab == 'location'): ?>
  <div class="main-content">
    <div class="left-section">
      <div class="info-box">
        <!-- Move subnav here -->
        <div class="subnav" style="margin-bottom: 18px;">
          <a href="?id=<?= urlencode($propertyId) ?>&tab=description" <?= $tab == 'description' ? 'style="background-color:#ffe7db;"' : '' ?>>DESCRIPTION</a>
          <a href="?id=<?= urlencode($propertyId) ?>&tab=location" <?= $tab == 'location' ? 'style="background-color:#ffe7db;"' : '' ?>>LOCATION</a>
          <a href="?id=<?= urlencode($propertyId) ?>&tab=rental" <?= $tab == 'rental' ? 'style="background-color:#ffe7db;"' : '' ?>>RENTAL & DEPOSIT</a>
        </div>
        <h2>Location - <?= htmlspecialchars($property['property_name']) ?></h2>
        <?php if (!empty($property['map_link'])): ?>
          <iframe 
            src="<?= htmlspecialchars($property['map_link']) ?>" 
            width="100%" height="300" allowfullscreen="" loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        <?php else: ?>
          <p>Map not available.</p>
        <?php endif; ?>
      </div>
    </div>
    <div class="right-section">
      <?php if ($property['status'] === 'rented'): ?>
        <button onclick="alert('Sorry, this property is already rented and cannot be reserved.')" class="btn btn-default" style="background-color: #f8d7da; color: #721c24; cursor: not-allowed;">PROPERTY RENTED - UNAVAILABLE</button>
      <?php else: ?>
        <a href="reservationForm.php?property_id=<?= urlencode($property['property_id']) ?>" class="btn btn-default">RESERVE NOW</a>
      <?php endif; ?>
      <a href="feedback.php?property_id=<?= urlencode($property['property_id']) ?>" class="btn btn-default">FEEDBACK</a>
      <a href="#" class="btn btn-default">LISTING STATUS: <?= htmlspecialchars($property['status']) ?></a>
    </div>
  </div>

<?php elseif ($tab == 'rental'): ?>
  <div class="main-container">
    <div class="left-section">
      <div class="info-box">
        <!-- Move subnav here -->
        <div class="subnav" style="margin-bottom: 18px;">
          <a href="?id=<?= urlencode($propertyId) ?>&tab=description" <?= $tab == 'description' ? 'style="background-color:#ffe7db;"' : '' ?>>DESCRIPTION</a>
          <a href="?id=<?= urlencode($propertyId) ?>&tab=location" <?= $tab == 'location' ? 'style="background-color:#ffe7db;"' : '' ?>>LOCATION</a>
          <a href="?id=<?= urlencode($propertyId) ?>&tab=rental" <?= $tab == 'rental' ? 'style="background-color:#ffe7db;"' : '' ?>>RENTAL & DEPOSIT</a>
        </div>
        <h2>RENTAL & DEPOSIT</h2>
        <h3><?= htmlspecialchars($property['property_name']) ?></h3>
        <table>
          <thead>
            <tr>
              <th style="text-align: left;">COMPONENTS</th>
              <th style="text-align: center;">AMOUNT (RM)</th>
            </tr>
          </thead>
          <tbody>
            <tr>
    <td>Security Deposit</td>
    <td style="text-align: center;">
      <?= isset($cost['security_depo']) ? number_format($cost['security_depo'], 2) : '-' ?>
    </td>
  </tr>
  <tr>
    <td>Utility Deposit</td>
    <td style="text-align: center;">
      <?= isset($cost['utility_depo']) ? number_format($cost['utility_depo'], 2) : '-' ?>
    </td>
  </tr>
  <tr>
    <td>Advanced Rent</td>
    <td style="text-align: center;">
      <?= number_format($property['price'], 2) ?>
    </td>
  </tr>
  <tr class="total-row">
    <td>TOTAL DEPOSIT</td>
    <td style="text-align: center;">
      <?php
        $total = (isset($cost['security_depo']) ? $cost['security_depo'] : 0)
               + (isset($cost['utility_depo']) ? $cost['utility_depo'] : 0)
               + $property['price'];
        echo number_format($total, 2);
      ?>
    </td>
  </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="right-section">
      <?php if ($property['status'] === 'rented'): ?>
        <button onclick="alert('Sorry, this property is already rented and cannot be reserved.')" class="btn btn-default" style="background-color: #f8d7da; color: #721c24; cursor: not-allowed;">PROPERTY RENTED - UNAVAILABLE</button>
      <?php else: ?>
        <a href="reservationForm.php?property_id=<?= urlencode($property['property_id']) ?>" class="btn btn-default">RESERVE NOW</a>
      <?php endif; ?>
      <a href="feedback.php?property_id=<?= urlencode($property['property_id']) ?>" class="btn btn-default">FEEDBACK</a>
      <a href="#" class="btn btn-default">LISTING STATUS: <?= htmlspecialchars($property['status']) ?></a>
    </div>
  </div>
<?php endif; ?>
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

