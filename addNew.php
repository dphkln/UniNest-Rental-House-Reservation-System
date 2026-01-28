<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in as owner
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    strtolower($_SESSION['role']) !== 'house owner'
) {
    echo "<script>alert('You must log in as a house owner to access this page.'); window.location='login.php';</script>";
    exit;
}

include 'dbconn.php';



// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // House table fields
    $property_name = $_POST['property_name'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    $residential_type = $_POST['residential_type'];
    $user_id = $_SESSION['user_id'];
    
    // Debug: Check if user_id is valid
    if (empty($user_id)) {
        die("Error: No valid user_id in session. Please log in again.");
    }
    
    // Verify user exists in database
    $check_user = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
    $check_user->bind_param("i", $user_id);
    $check_user->execute();
    $user_result = $check_user->get_result();
    
    if ($user_result->num_rows === 0) {
        die("Error: User ID $user_id does not exist in database. Please log in again.");
    }

    // HouseDetails table fields
    $furnished = $_POST['furnished'];
    $num_rooms = $_POST['num_rooms'];
    $num_bathrooms = $_POST['num_bathrooms'];
    $description = $_POST['description'];
    $map_link = $_POST['map_link'];

    // Cost table fields
    $security_depo = $_POST['security_depo'];
    $utility_depo = $_POST['utility_depo'];
    $advanced_rent = $_POST['advanced_rent'];

    // File upload setup
    $uploadDir = "uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $uploadOk = true;

    // Process main_image
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] == 0) {
        $main_image = uniqid("main_") . "_" . basename($_FILES['main_image']['name']);
        $main_image_path = $uploadDir . $main_image;
        move_uploaded_file($_FILES['main_image']['tmp_name'], $main_image_path);
    } else {
        $uploadOk = false;
    }

    // Process gallery_images (multiple files)
    $gallery_images = [];
    if (!empty($_FILES['gallery_images']['name'][0])) {
        foreach ($_FILES['gallery_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['gallery_images']['error'][$key] === 0) {
                $filename = uniqid("gallery_") . "_" . basename($_FILES['gallery_images']['name'][$key]);
                move_uploaded_file($tmp_name, $uploadDir . $filename);
                $gallery_images[] = $filename;
            }
        }
    }
    $gallery_image = implode(',', $gallery_images); // Store as comma-separated string

    if ($uploadOk) {
        // 1. Insert into House table
        $sql = "INSERT INTO Property (owner_id, property_name, address, price, residential_type, main_image, gallery_images)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issdsss", $user_id, $property_name, $address, $price, $residential_type, $main_image, $gallery_image);
        if ($stmt->execute()) {
            $property_id = $stmt->insert_id; // Get the new property_id

            // 2. Insert into HouseDetails table (NO deposit/rent fields here)
            $sql2 = "INSERT INTO PropertyDetails (property_id, furnished, num_rooms, num_bathrooms, description, map_link)
                     VALUES (?, ?, ?, ?, ?, ?)";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("isisss", $property_id, $furnished, $num_rooms, $num_bathrooms, $description, $map_link);
            if ($stmt2->execute()) {

                $sql3 = "INSERT INTO Cost (property_id, security_depo, utility_depo, advanced_rent)
         VALUES (?, ?, ?, ?)";
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("iddd", $property_id, $security_depo, $utility_depo, $advanced_rent);
$stmt3->execute();
$stmt3->close();

                echo "<script>alert('✅ New property added successfully!'); window.location='addNew.php';</script>";
            } else {
                echo "❌ Database Error (HouseDetails): " . $stmt2->error;
            }
            $stmt2->close();
        } else {
            echo "❌ Database Error (House): " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "❌ Failed to upload the main image.";
    }

    $conn->close();
}
?>

<!-- HTML Section -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Property</title>
  <link rel="stylesheet" href="navbar.css"> 
  <link rel="stylesheet" href="sidebar.css"> 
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
      min-height: 100vh;
      width: 100%;
      box-sizing: border-box;
    }

    .main {
      flex: 1;
      padding: 30px 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      box-sizing: border-box;
      width: 100%;
    }

    .form-box {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: none;      /* Remove max-width */
      min-width: 0;
      box-sizing: border-box;
      margin: 0 10px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid #999;
      border-radius: 10px;
      box-sizing: border-box;
    }

    .form-group textarea {
      height: 100px;
      resize: vertical;
    }

    .submit-btn {
      padding: 10px 20px;
      background: #3b1e07;
      color: white;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      width: 100%;
      max-width: 200px;
    }

    .grid-container {
  display: flex;
  flex-wrap: wrap;
  gap: 24px;
  justify-content: space-between;
  width: 100%;
}
.section-box {
  flex: 1 1 48%;
  min-width: 350px;
  min-height: 370px;
  max-width: 49%;
  box-sizing: border-box;
  margin-top: 0;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  border: 1px solid #ddd;
  padding: 20px;
  border-radius: 10px;
  background-color:rgb(252, 235, 221);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
@media (max-width: 1200px) {
  .section-box {
    min-width: 280px;
  }
}

    @media (max-width: 900px) {
      .container {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        max-width: none;
        height: auto;
        border-right: none;
        border-bottom: 3px solid white;
      }
      .main {
        padding: 10px 0;
        min-height: unset;
      }
      .form-box {
        padding: 10px;
        max-width: 100%;
        margin: 0;
      }
      .grid-container {
        flex-direction: column;
        gap: 16px;
      }
      .section-box {
        max-width: 100%;
        min-width: 0;
      }
    }


    .section-box h3 {
      margin-top: 0;
      color: #5d3d3d;
    }
  </style>
</head>
<body>
  <nav class="navibar">
    <div class="branding img">
      <img src="images used/uninestlogo.png" alt="UniNest Logo" />
      <span class="brand-name">UniNest</span>
    </div>
    <div class="profile-dropdown">
    <div class="profile-icon" tabindex="0" style="font-size: 1.6em; display: flex; align-items: center; justify-content: center;">
      👤
    </div>
    <div class="dropdown-content">
      <a href="Profile.php">My Profile</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>
  </nav>

  <div class="container">
    <div class="sidebar">
      <a href="homepageOwner.php">HOME</a>
      <a href="addNew.php">ADD PROPERTY</a>
      <a href="houselistingOwner.php">PROPERTIES</a>
      <a href="reservationOwner.php">RESERVATION</a>
      <a href="tenants.php">TENANTS</a>
      <a href="report.php">ANALYTICS</a>
    </div>
    <div class="main">
      <div class="form-box">
        <h2>🏠 ADD NEW PROPERTY</h2>
        <form method="POST" enctype="multipart/form-data">
          <div class="grid-container">
            <!-- House Information section -->
            <div class="section-box">
              <h3>Property Information</h3>
              <div class="form-group">
                <label>PROPERTY NAME</label>
                <input type="text" name="property_name" required />
              </div>
              <div class="form-group">
                <label>ADDRESS</label>
                <input type="text" name="address" required />
              </div>
              <div class="form-group">
                <label>PRICE (RM)</label>
                <input type="text" name="price" pattern="^\d+(\.\d{1,2})?$" required placeholder="e.g. 500.00" />
              </div>
              <div class="form-group">
                <label>RESIDENTIAL TYPE</label>
                <select name="residential_type" id="residential_type" required>
                  <option value="">Select type...</option>
                  <option value="Apartment">Apartment</option>
                  <option value="Landed House">Landed House</option>
                  <option value="Room">Room</option>
                </select>
              </div>
              <div class="form-group">
                <label>FURNISHED</label>
                <select name="furnished" required>
                  <option value="Fully Furnished">Fully Furnished</option>
                  <option value="Partially Furnished">Partially Furnished</option>
                  <option value="Unfurnished">Unfurnished</option>
                </select>
              </div>
              <div class="form-group" id="num_rooms_group">
                <label>NUMBER OF ROOMS</label>
                <input type="number" name="num_rooms" min="1" max="10" required />
              </div>
              <div class="form-group" id="num_bathrooms_group">
                <label>NUMBER OF BATHROOMS</label>
                <input type="number" name="num_bathrooms" min="1" max="10" required />
              </div>
            </div>

            <!-- Rental & Deposit section (NO price field here) -->
            <div class="section-box">
              <h3>Rental & Deposit</h3>
              <div class="form-group">
                <label>SECURITY DEPOSIT (RM)</label>
                <input type="text" name="security_depo" pattern="^\d+(\.\d{1,2})?$" required placeholder="e.g. 500.00" />
              </div>
              <div class="form-group">
                <label>UTILITY DEPOSIT (RM)</label>
                <input type="text" name="utility_depo" pattern="^\d+(\.\d{1,2})?$" required placeholder="e.g. 100.00" />
              </div>
              <div class="form-group">
                <label>ADVANCED RENT (RM)</label>
                <input type="text" name="advanced_rent" pattern="^\d+(\.\d{1,2})?$" required placeholder="e.g. 800.00" />
              </div>
            </div>

            <div class="section-box">
              <h3>Description & Map</h3>
              <div class="form-group">
                <label>DESCRIPTION</label>
                <textarea name="description" placeholder="E.g. Cozy room near campus with Wi-Fi, AC, and nearby stores." required></textarea>
              </div>
              <div class="form-group">
                <label>MAP LINK</label>
                <input type="text" name="map_link" required />
                <small style="color:gray;">Paste Google Maps embed link.</small>
              </div>
            </div>

            <div class="section-box">
              <h3>Upload Images</h3>
              <div class="form-group">
                <label>Main Image:</label>
                <input type="file" name="main_image" accept="image/*" required />
              </div>
              <div class="form-group">
                <label>Gallery Images:</label>
                <input type="file" name="gallery_images[]" accept="image/*" multiple />
              </div>
            </div>
          </div>
          <div style="text-align: center;">
            <br><button type="submit" class="submit-btn">Submit</button>
          </div>
        </form>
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

