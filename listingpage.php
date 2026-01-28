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

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$price = $_GET['price'] ?? '';
$furnished = $_GET['furnished'] ?? '';
$status = $_GET['status'] ?? '';
$furnishing_type = $_GET['furnishing_type'] ?? '';

$sql = "SELECT property.*, propertydetails.furnished
        FROM Property property
        LEFT JOIN PropertyDetails propertydetails ON property.property_id = propertydetails.property_id
        WHERE 1=1";
$params = [];
$typestr = "";

if (!empty($search)) {
    $sql .= " AND (property_name LIKE ? OR address LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $typestr .= "ss";
}
if (!empty($type)) {
    $sql .= " AND residential_type = ?";
    $params[] = $type;
    $typestr .= "s";
}
if (!empty($price)) {
    if ($price === '1000-above') {
        $sql .= " AND price >= ?";
        $params[] = 1000;
        $typestr .= "d";
    } else {
        list($min, $max) = explode('-', $price);
        $sql .= " AND price >= ? AND price <= ?";
        $params[] = $min;
        $params[] = $max;
        $typestr .= "dd";
    }
}

if (!empty($furnished)) {
    $sql .= " AND propertydetails.furnished = ?";
    $params[] = $furnished;
    $typestr .= "s";
}

if (!empty($status)) {
    $sql .= " AND property.status = ?";
    $params[] = $status;
    $typestr .= "s";
}

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($typestr, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>Properties Listing</title>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
    }

    .main-container {
      display: flex;
      padding: 30px;
    }

    .sidebar {
      width: 250px;
      background-color: #ffff;
      padding: 20px;
      border-radius: 15px;
      margin-right: 30px;
    }

    .sidebar h4 {
      margin-bottom: 10px;
      color: #3B1E07;
    }

    .sidebar select {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-family: 'Arial', sans-serif;
    }

    .property-list {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
      align-items: start;
    }

    .property-card {
      background-color: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: transform 0.2s;
      height: 280px; /* Fixed height for all cards */
      display: flex;
      flex-direction: column;
    }

    .property-card:hover {
      transform: scale(1.02);
    }

    .property-card img {
      width: 100%;
      height: 180px; /* Fixed image height */
      object-fit: cover;
      flex-shrink: 0;
    }

    .property-info {
      padding: 15px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .property-price {
      color: #3B1E07;
      font-size: 16px;
    }

    .property-title {
      color: #3B1E07;
      font-weight: bold;
      font-size: 18px;
    }

    .rating {
      text-align: right;
      padding: 0 15px 15px;
      font-size: 14px;
      color: #888;
    }


    .rightsection {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .searchbar {
      position: relative;
    }

    .searchbar input {
      padding: 10px 40px 10px 15px;
      border-radius: 20px;
      border: 1px solid #ccc;
      outline: none;
      font-size: 16px;
    }

    .searchbar span {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 18px;
      color: #888;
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
    <a href="listingpage.php">PROPERTIES</a>
    <a href="reservationStatus.php">RESERVATION</a>
  </div>
  <div class="rightsection">
    <!-- Search Bar -->
    <form method="get" style="display:inline-block; margin-right:20px;">
      <div class="searchbar">
        <input type="text" name="search" placeholder="Enter keyword" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit" style="background:none; border:none; cursor:pointer; font-size:1.2em;">🔍</button>
      </div>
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

<!-- Main Content -->
<div class="main-container">

  <!-- Sidebar Filters -->
  <form method="get" id="filterForm">
  <div class="sidebar">
    <h4>PRICE RANGE PER MONTH</h4>
    <select name="price" onchange="document.getElementById('filterForm').submit()">
      <option value="" <?= empty($_GET['price']) ? 'selected' : '' ?>>None (All Prices)</option>
      <option value="400-600" <?= isset($_GET['price']) && $_GET['price']=='400-600' ? 'selected' : '' ?>>RM 400 - RM 600</option>
      <option value="600-800" <?= isset($_GET['price']) && $_GET['price']=='600-800' ? 'selected' : '' ?>>RM 600 - RM 800</option>
      <option value="800-1000" <?= isset($_GET['price']) && $_GET['price']=='800-1000' ? 'selected' : '' ?>>RM 800 - RM 1000</option>
      <option value="1000-above" <?= isset($_GET['price']) && $_GET['price']=='1000-above' ? 'selected' : '' ?>>RM 1000 and above</option>
    </select>

    <h4>RESIDENTIAL TYPE</h4>
    <select name="type" onchange="document.getElementById('filterForm').submit()">
      <option value="" <?= empty($_GET['type']) ? 'selected' : '' ?>>None (All Types)</option>
      <option value="Apartment" <?= isset($_GET['type']) && $_GET['type']=='Apartment' ? 'selected' : '' ?>>Apartment</option>
      <option value="Landed House" <?= isset($_GET['type']) && $_GET['type']=='Landed House' ? 'selected' : '' ?>>Landed Property</option>
      <option value="Room" <?= isset($_GET['type']) && $_GET['type']=='Room' ? 'selected' : '' ?>>Room</option>
    </select>

    <h4>FURNISHING TYPE</h4>
    <select name="furnished" onchange="document.getElementById('filterForm').submit()">
      <option value="" <?= empty($_GET['furnished']) ? 'selected' : '' ?>>None (All Furnishing)</option>
      <option value="Fully Furnished" <?= isset($_GET['furnished']) && $_GET['furnished']=='Fully Furnished' ? 'selected' : '' ?>>Fully Furnished</option>
      <option value="Partially Furnished" <?= isset($_GET['furnished']) && $_GET['furnished']=='Partially Furnished' ? 'selected' : '' ?>>Partially Furnished</option>
      <option value="Unfurnished" <?= isset($_GET['furnished']) && $_GET['furnished']=='Unfurnished' ? 'selected' : '' ?>>Unfurnished</option>
    </select>
  </div>
  </form>
  
  <!-- Property Listings -->
  <div class="property-list">
  
    <?php
if (!$result) {
  echo "SQL Error: " . $conn->error;
} elseif (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    echo '<a href="property-details.php?id=' . htmlspecialchars($row['property_id']) . '" style="text-decoration: none; color: inherit;">
            <div class="property-card">
              <img src="uploads/' . htmlspecialchars($row['main_image']) . '" alt="' . htmlspecialchars($row['property_name']) . '">
              <div class="property-info">
                <div class="property-title">' . htmlspecialchars($row['property_name']) . '</div>
                <div class="property-price">RM ' . number_format($row['price'], 2) . ' /month</div>
              </div>
            </div>
          </a>';
  }
} else {
  echo "<p>No properties found.</p>";
}
?>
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


