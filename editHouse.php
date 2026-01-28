<?php
session_start();
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    strtolower($_SESSION['role']) !== 'house owner'
) {
    echo "<script>alert('You must log in as a house owner to access this page.'); window.location='login.php';</script>";
    exit;
}



include 'dbconn.php';
$ownerName = $_SESSION['ownerName'] ?? "owner";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_id = intval($_POST['property_id']);
} else {
    if (!isset($_GET['property_id'])) {
        header("Location: houselistingOwner.php");
        exit;
    }
    $property_id = intval($_GET['property_id']);
}

// Fetch house data
$result = $conn->query("SELECT * FROM Property WHERE property_id = $property_id");
if (!$result || $result->num_rows === 0) {
    die("House not found.");
}
$row = $result->fetch_assoc();

// Fetch house details (description)
$descResult = $conn->query("SELECT description FROM PropertyDetails WHERE property_id = $property_id");
$description = "";
if ($descResult && $descRow = $descResult->fetch_assoc()) {
    $description = $descRow['description'];
}

// Fetch cost data
$costResult = $conn->query("SELECT security_depo, utility_depo, advanced_rent FROM cost WHERE property_id = $property_id");
$cost = ['security_depo' => '', 'utility_depo' => '', 'advanced_rent' => ''];
if ($costResult && $costRow = $costResult->fetch_assoc()) {
    $cost = $costRow;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_name = htmlspecialchars(trim($_POST['property_name']));
    $address = htmlspecialchars(trim($_POST['address']));
    $price = htmlspecialchars(trim($_POST['price']));
    $description = htmlspecialchars(trim($_POST['description']));
    $status = ($_POST['status'] === 'rented') ? 'rented' : 'available';

    $updateImage = "";
    $params = [$property_name, $address, $price, $status];

    // Handle image upload if new image is provided
    if (!empty($_FILES['main_image']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxFileSize = 5 * 1024 * 1024; // 5MB
        $fileType = $_FILES['main_image']['type'];
        $fileSize = $_FILES['main_image']['size'];

        if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
            // Delete old image
            if (!empty($row['main_image']) && file_exists("uploads/" . $row['main_image'])) {
                unlink("uploads/" . $row['main_image']);
            }
            // Save new image
            $ext = pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION);
            $newImage = uniqid('house_', true) . '.' . $ext;
            move_uploaded_file($_FILES['main_image']['tmp_name'], "uploads/" . $newImage);
            $updateImage .= ", main_image=?";
            $params[] = $newImage;
        } else {
            echo "<script>alert('Invalid image file.');</script>";
        }
    }

    $params[] = $property_id;
    $sql = "UPDATE Property SET 
                property_name=?, 
                address=?, 
                price=?,
                status=?
                $updateImage
            WHERE property_id=?";
    $stmt = $conn->prepare($sql);

    $types = str_repeat('s', count($params) - 1) . 'i';
    $stmt->bind_param($types, ...$params);

    $success = $stmt->execute();
    $stmt->close();

    // Update description in HouseDetails
    $stmt2 = $conn->prepare("UPDATE PropertyDetails SET description=? WHERE property_id=?");
    $stmt2->bind_param("si", $description, $property_id);
    $success2 = $stmt2->execute();
    $stmt2->close();

    // Update cost table
    if (isset($_POST['security_depo'], $_POST['utility_depo'], $_POST['advanced_rent'])) {
        $security_depo = $_POST['security_depo'];
        $utility_depo = $_POST['utility_depo'];
        $advanced_rent = $_POST['advanced_rent'];
        $stmt3 = $conn->prepare("UPDATE cost SET security_depo=?, utility_depo=?, advanced_rent=? WHERE property_id=?");
        $stmt3->bind_param("dddi", $security_depo, $utility_depo, $advanced_rent, $property_id);
        $stmt3->execute();
        $stmt3->close();
    }

    // Update house status
    $status = ($_POST['status'] === 'rented') ? 'rented' : 'available';
    $stmt4 = $conn->prepare("UPDATE Property SET status=? WHERE property_id=?");
    $stmt4->bind_param("si", $status, $property_id);
    $stmt4->execute();
    $stmt4->close();

    if ($success && $success2) {
        echo "<script>alert('House updated successfully!'); window.location='editHouse.php?property_id=$property_id';</script>";
        exit;
    } else {
        echo "Update failed: " . $conn->error;
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit House</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="formTable.css">
    <link rel="stylesheet" href="profile.css">
    <style>
        body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to right, #fff8e2, #cd9d91);
  min-height: 100vh;
}

.container {
  display: flex;
  margin-top: 60px;
  min-height: calc(100vh - 60px);
}

.main-content {
  margin-left: 220px;
  padding: 20px;
  flex: 1;
  width: calc(100% - 220px);
  box-sizing: border-box;
}

.form-container {
  background: #fff;
  padding: 30px 35px;
  border-radius: 18px;
  box-shadow: 0 6px 24px rgba(0, 0, 0, 0.10);
  max-width: 100%;
  width: 100%;
  box-sizing: border-box;
}

.form-container h2 {
  text-align: center;
  color: #5c3c2f;
  font-size: 1.8rem;
  margin-bottom: 25px;
}

.form-table label {
  display: block;
  margin-top: 20px;
  font-weight: 500;
  color: #3B1E07;
  font-size: 1rem;
}

.form-table input[type="text"],
.form-table input[type="file"],
.form-table textarea {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1rem;
  background: #f9f6f2;
  margin-top: 6px;
  box-sizing: border-box;
}

.form-table textarea {
  resize: vertical;
  min-height: 100px;
}

.form-table img {
  display: block;
  margin-top: 12px;
  border-radius: 8px;
  max-width: 100%;
  height: auto;
}

.form-table input[type="submit"] {
  margin-top: 25px;
  padding: 12px;
  width: 100%;
  background-color: #3b1e07; /* brown */
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.2s ease;
}
.update-btn {
  margin-top: 25px;
  padding: 12px;
  width: 100%;
  background-color: #3b1e07; /* brown */
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.2s ease;
}
.update-btn:hover {
  background-color: #5d3d3d;
}

    .sidebar {
      width: 220px;
      background-color: #5d3d3d; /* brown */
      color: white;
      height: calc(100vh - 70px);
      top: 60px;
      position: fixed;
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

    /* Stylish dropdown for status */
.form-table select[name="status"] {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1rem;
  background: #f9f6f2;
  margin-top: 6px;
  margin-bottom: 20px;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,<svg width='16' height='16' fill='gray' xmlns='http://www.w3.org/2000/svg'><path d='M4 6l4 4 4-4'/></svg>");
  background-repeat: no-repeat;
  background-position: right 12px center;
  background-size: 18px 18px;
  transition: border-color 0.2s;
}
.form-table select[name="status"]:focus {
  border-color: #3b1e07;
  outline: none;
}

    </style>
</head>
<body>
    <!-- Top Navbar -->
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
      <a href="report.php">ANALYTICS</a>
    </div>
        <div class="main-content">
            <div class="form-container">
                <h2>Edit Property Details</h2>
                <form method="post" enctype="multipart/form-data" class="form-table">
                    <input type="hidden" name="property_id" value="<?= $property_id ?>">

                    <label>Property Name:</label>
                    <input type="text" name="property_name" value="<?= htmlspecialchars($row['property_name']) ?>">

                    <label>Address:</label>
                    <input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>">

                    <label>Price:</label>
                    <input type="text" name="price" value="<?= htmlspecialchars($row['price']) ?>">

                    <label>Description:</label>
                    <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

                    <label>Update Image (Optional):</label>
                    <input type="file" name="main_image" accept="image/*">
                    <?php if (!empty($row['main_image'])): ?>
        <img id="house-preview" src="uploads/<?= htmlspecialchars($row['main_image']) ?>" width="200" alt="Current Image">
    <?php endif; ?>

                    <label>Security Deposit (RM):</label>
                    <input type="text" name="security_depo" value="<?= htmlspecialchars($cost['security_depo']) ?>">

                    <label>Utility Deposit (RM):</label>
                    <input type="text" name="utility_depo" value="<?= htmlspecialchars($cost['utility_depo']) ?>">

                    <label>Advanced Rent (RM):</label>
                    <input type="text" name="advanced_rent" value="<?= htmlspecialchars($cost['advanced_rent']) ?>">

                    <!-- Show current status above the status dropdown -->
<label><strong>Current Status:</strong>
    <span style="color:<?= $row['status'] === 'rented' ? '#e74c3c' : '#2ecc71' ?>">
        <?= ucfirst($row['status']) ?>
    </span>
</label>

<label>Status:</label>
<select name="status" required>
    <option value="available" <?= $row['status'] === 'available' ? 'selected' : '' ?>>Available</option>
    <option value="rented" <?= $row['status'] === 'rented' ? 'selected' : '' ?>>Rented</option>
</select>

                    <button type="submit" class="update-btn">Update Property</button>
                </form>
            </div>
        </div>
    </div>
   <script>
document.querySelector('input[name="main_image"]').addEventListener('change', function(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('house-preview');
  if (file && preview) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
    };
    reader.readAsDataURL(file);
  }
});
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
