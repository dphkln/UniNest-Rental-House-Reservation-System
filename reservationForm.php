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

include 'dbconn.php';

// Get user ID from session (make sure user is logged in)
$user_id = $_SESSION['user_id'];

// Get user's email from the users table (no need to duplicate)
$user_email = '';
$user_result = $conn->query("SELECT email, username FROM users WHERE user_id = $user_id");
if ($user_row = $user_result->fetch_assoc()) {
    $user_email = $user_row['email'];
    $username = $user_row['username'];
}

// Get property_id from URL or POST
$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : (isset($_POST['property_id']) ? intval($_POST['property_id']) : 0);
$property_name = '';
$property_status = '';
if ($property_id) {
    $result = $conn->query("SELECT property_name, status FROM Property WHERE property_id = $property_id");
    if ($row = $result->fetch_assoc()) {
        $property_name = $row['property_name'];
        $property_status = $row['status'];
    }
}

// Only process form if submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_id = intval($_POST['property_id']);
    
    // Check if house is still available before processing
    $house_check = $conn->query("SELECT status FROM Property WHERE property_id = $property_id");
    if ($house_row = $house_check->fetch_assoc()) {
        if ($house_row['status'] === 'rented') {
            echo "<script>alert('Sorry, this property is already rented and cannot be reserved.'); window.history.back();</script>";
            exit;
        }
    }
    
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $student_name = trim($_POST['student_name']);
    $contact_number = trim($_POST['contact_number']);

    // Basic validation
    if (!$property_id || !$start_date || !$end_date || !$student_name || !$contact_number) {
        die("All required fields must be filled.");
    }

    // Check at least one month
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    $months = ($interval->y * 12) + $interval->m;
    if ($months < 1 || ($months === 1 && $end->format('d') < $start->format('d'))) {
        die("Reservation must be at least one month.");
    }

    // Handle file uploads
    $uploadDir = "uploads/";
    $student_card_image = '';
    $uni_letter = '';

    // Create uploads directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle Student ID Card upload
    if (isset($_FILES['student_card']) && $_FILES['student_card']['error'] === UPLOAD_ERR_OK) {
        $student_card_ext = pathinfo($_FILES['student_card']['name'], PATHINFO_EXTENSION);
        $student_card_image = 'student_card_' . time() . '_' . $user_id . '.' . $student_card_ext;
        $student_card_path = $uploadDir . $student_card_image;
        
        if (!move_uploaded_file($_FILES['student_card']['tmp_name'], $student_card_path)) {
            die("Failed to upload student ID card.");
        }
    } else {
        die("Student ID card is required.");
    }

    // Handle Acceptance Letter upload
    if (isset($_FILES['acceptance_letter']) && $_FILES['acceptance_letter']['error'] === UPLOAD_ERR_OK) {
        $letter_ext = pathinfo($_FILES['acceptance_letter']['name'], PATHINFO_EXTENSION);
        $uni_letter = 'uni_letter_' . time() . '_' . $user_id . '.' . $letter_ext;
        $letter_path = $uploadDir . $uni_letter;
        
        if (!move_uploaded_file($_FILES['acceptance_letter']['tmp_name'], $letter_path)) {
            die("Failed to upload acceptance letter.");
        }
    } else {
        die("University acceptance letter is required.");
    }

    // Insert reservation with student info (email is fetched from users table via user_id)
    $stmt = $conn->prepare("INSERT INTO Reservation (user_id, property_id, start_date, end_date, student_name, contact_number, student_card_image, uni_letter) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssss", $user_id, $property_id, $start_date, $end_date, $student_name, $contact_number, $student_card_image, $uni_letter);

    if ($stmt->execute()) {
        echo "<script>alert('Reservation submitted successfully! Please wait for owner approval.'); window.location='property-details.php?id=$property_id';</script>";
        exit;
    } else {
        echo "Error: " . $stmt->error;
        exit;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UniNest - Reservation</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .form-box {
      background: #fff;
      padding: 40px 35px 30px 35px;
      border-radius: 18px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.10);
      max-width: 500px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      max-height: 90vh;
      overflow-y: auto;
    }
    .form-box h2 {
      margin-bottom: 25px;
      color: #5c3c2f;
      font-size: 2rem;
      letter-spacing: 1px;
    }
    .form-group {
      width: 100%;
      margin-bottom: 18px;
      display: flex;
      flex-direction: column;
    }
    .form-group label {
      margin-bottom: 7px;
      font-weight: 500;
      color: #3B1E07;
      font-size: 1rem;
    }
    .form-group input[type="text"],
    .form-group input[type="date"],
    .form-group input[type="email"],
    .form-group input[type="tel"],
    .form-group input[type="file"] {
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 1rem;
      background: #f9f6f2;
      transition: border-color 0.2s;
    }
    .form-group input[type="text"]:focus,
    .form-group input[type="date"]:focus,
    .form-group input[type="email"]:focus,
    .form-group input[type="tel"]:focus,
    .form-group input[type="file"]:focus {
      border-color: #c39c92;
      outline: none;
    }
    .file-info {
      font-size: 0.9rem;
      color: #666;
      margin-top: 5px;
    }
    .required {
      color: #e74c3c;
    }
    .submit-btn {
      margin-top: 10px;
      width: 100%;
      padding: 12px;
      background-color: #5c3c2f;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.2s;
    }
    .submit-btn:hover {
      background-color: #3b1e07;
    }
    @media (max-width: 500px) {
      .form-box {
        padding: 25px 10px;
      }
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Make a Reservation</h2>
    <?php if ($property_status === 'rented'): ?>
      <div style="text-align: center; padding: 20px; background: #f8d7da; color: #721c24; border-radius: 8px; margin-bottom: 20px;">
        <h3>⚠️ House Not Available</h3>
        <p>This house is currently rented and not available for new reservations.</p>
        <a href="listingpage.php" style="background: #3B1E07; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;">Browse Other Houses</a>
      </div>
    <?php else: ?>
    <form action="" method="POST" autocomplete="off" enctype="multipart/form-data">
      <div class="form-group">
        <label>House:</label>
        <input type="text" value="<?= htmlspecialchars($property_name) ?>" readonly>
        <input type="hidden" name="property_id" value="<?= $property_id ?>">
      </div>
      
      <div class="form-group">
        <label for="student_name">Full Name<span class="required">*</span>:</label>
        <input type="text" name="student_name" id="student_name" required placeholder="Enter your full name" value="<?= htmlspecialchars($username) ?>">
        <div class="file-info">Pre-filled with your username. You can update it if needed.</div>
      </div>
      
      <div class="form-group">
        <label for="contact_number">Contact Number <span class="required">*</span>:</label>
        <input type="tel" name="contact_number" id="contact_number" required placeholder="e.g., +601234567890">
      </div>
      
      <div class="form-group">
        <label>Account Email:</label>
        <input type="email" value="<?= htmlspecialchars($user_email) ?>" readonly style="background: #f0f0f0; cursor: not-allowed;">
        <div class="file-info">Your account email from the users table (automatically linked to your reservation).</div>
      </div>
      
      <div class="form-group">
        <label for="start_date">Rental Start Date <span class="required">*</span>:</label>
        <input type="date" name="start_date" id="start_date" required>
      </div>
      
      <div class="form-group">
        <label for="end_date">Rental End Date <span class="required">*</span>:</label>
        <input type="date" name="end_date" id="end_date" required>
      </div>
      
      <div class="form-group">
        <label for="student_card">Student ID Card <span class="required">*</span>:</label>
        <input type="file" name="student_card" id="student_card" accept="image/*,.pdf" required>
        <div class="file-info">Upload a clear photo of your student ID card (JPG, PNG, or PDF)</div>
      </div>
      
      <div class="form-group">
        <label for="acceptance_letter">University Acceptance Letter <span class="required">*</span>:</label>
        <input type="file" name="acceptance_letter" id="acceptance_letter" accept="image/*,.pdf" required>
        <div class="file-info">Upload your university acceptance letter (JPG, PNG, or PDF)</div>
      </div>
      
      <button type="submit" class="submit-btn">Submit Reservation</button>
    </form>
    <?php endif; ?>
  </div>
  <script>
  // Client-side validation
  document.querySelector('form').addEventListener('submit', function(e) {
      const start = document.querySelector('input[name="start_date"]').value;
      const end = document.querySelector('input[name="end_date"]').value;
      const studentCard = document.querySelector('input[name="student_card"]').files[0];
      const acceptanceLetter = document.querySelector('input[name="acceptance_letter"]').files[0];
      
      // Validate date range
      if (start && end) {
          const startDate = new Date(start);
          const endDate = new Date(end);
          const diffMonths = (endDate.getFullYear() - startDate.getFullYear()) * 12 +
                             (endDate.getMonth() - startDate.getMonth());
          if (diffMonths < 1 || (diffMonths === 1 && endDate.getDate() < startDate.getDate())) {
              alert("Reservation must be at least one month.");
              e.preventDefault();
              return;
          }
      }
      
      // Validate file uploads
      if (!studentCard) {
          alert("Please upload your student ID card.");
          e.preventDefault();
          return;
      }
      
      if (!acceptanceLetter) {
          alert("Please upload your university acceptance letter.");
          e.preventDefault();
          return;
      }
      
      // Validate file sizes (max 5MB each)
      if (studentCard.size > 5 * 1024 * 1024) {
          alert("Student ID card file size must be less than 5MB.");
          e.preventDefault();
          return;
      }
      
      if (acceptanceLetter.size > 5 * 1024 * 1024) {
          alert("University acceptance letter file size must be less than 5MB.");
          e.preventDefault();
          return;
      }
  });
  
  // Set minimum date to today
  document.addEventListener('DOMContentLoaded', function() {
      const today = new Date().toISOString().split('T')[0];
      document.querySelector('input[name="start_date"]').setAttribute('min', today);
      document.querySelector('input[name="end_date"]').setAttribute('min', today);
  });
  </script>
</body>
</html>
