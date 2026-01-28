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
require 'dbconn.php';



$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 0;
if ($property_id === 0) {
    die("No property selected.");
}

$feedbacks = $conn->query(
    "SELECT f.*, u.username 
     FROM Feedback f 
     JOIN users u ON f.student_id = u.user_id 
     WHERE f.property_id = $property_id 
     ORDER BY f.created_at DESC"
);

$propertyQuery = $conn->query("SELECT * FROM Property WHERE property_id = $property_id");
$property = $propertyQuery->fetch_assoc();

// Get average rating and count for this property
$ratingStats = $conn->query("SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM Feedback WHERE property_id = $property_id")->fetch_assoc();
$avg_rating = $ratingStats['avg_rating'] ? round($ratingStats['avg_rating'], 1) : '0.0';
$total_ratings = $ratingStats['total'];
$avg_stars = str_repeat('★', round($avg_rating)) . str_repeat('☆', 5 - round($avg_rating));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="profile.css">
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #fff8e2, #cd9d91);
        }
        .info-box {
            background: #fff;
            padding: 40px 35px 30px 35px;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.10);
            max-width: 1300px;
            width: 98vw;
            margin: 40px auto 0 auto;
            position: relative;
        }
        .property-header {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }
        .property-img-col {
            flex: 1;
            min-width: 260px;
        }
        .property-img-col img {
            width: 100%;
            border-radius: 12px;
            max-width: 380px;
        }
        .rating-box {
            background-color: #fff;
            margin-top: 20px;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .rating-box .score {
            font-size: 60px;
            font-weight: bold;
            color: #5b341a;
        }
        .stars {
            color: gold;
            font-size: 22px;
            margin-top: 5px;
        }
        .rating-box p {
            margin-top: 5px;
            color: #555;
        }
        .property-details-col {
            flex: 2;
            min-width: 320px;
        }
        .property-details-col h1 {
            font-size: 2.4rem;
            margin-bottom: 10px;
        }
        .review-box {
            background: #fff;
            padding: 30px 24px 24px 24px;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.10);
            flex: none;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            min-height: 320px;
            max-height: 600px;
            height: 100%;
            box-sizing: border-box;
            margin-bottom: 18px;
        }
        .review-header {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
        }
        .review-entry {
            margin-bottom: 20px;
        }
        .review-entry .user {
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .review-entry .stars {
            font-size: 18px;
            color: gold;
        }
        .review-entry .text {
            margin: 10px 0;
            color: #333;
        }
        .review-entry .date {
            font-size: 12px;
            color: #777;
        }
        .feedback-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: #3b1e07; 
            color: #fff;
            padding: 14px 28px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(60, 30, 7, 0.12);
            transition: background 0.2s, box-shadow 0.2s, transform 0.2s;
            width: 85%;
            position: absolute;
            top: 24px;
            right: 24px;
            z-index: 2;
            letter-spacing: 0.5px;
            text-decoration: none;
        }
        .feedback-btn:hover {
            background-color: #b97c6d;
            color: #fff;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 8px 24px rgba(60, 30, 7, 0.18);
        }
        @media (max-width: 900px) {
            .property-header {
                flex-direction: column;
                gap: 20px;
            }
            .info-box {
                padding: 20px 5vw;
            }
        }
    </style>
</head>
<body>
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
      <div class="searchbar">
        <input type="text" placeholder="Enter keyword">
        <span>🔍</span>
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
    </div>
  </div>

  <div class="info-box">
    <div class="property-header">
      <div class="property-img-col">
        <img src="uploads/<?= htmlspecialchars($property['main_image']) ?>" alt="<?= htmlspecialchars($property['property_name']) ?>">
        <div class="rating-box">
          <div class="score"><?= $avg_rating ?></div>
          <div class="stars"><?= $avg_stars ?></div>
          <p>Based on <?= $total_ratings ?> rating<?= $total_ratings == 1 ? '' : 's' ?></p>
        </div>
        <a href="submitAFeedback.php?property_id=<?= $property_id ?>" class="feedback-btn" style="position:static; margin-top:18px;">💬 Submit a Feedback</a>
      </div>
      <div class="property-details-col">
        <h1><?= htmlspecialchars($property['property_name']) ?></h1>
        <div class="review-box">
          <div class="review-header">
            <span>RECENT</span>
            <span>ALL RATINGS ▼</span>
          </div>
          <?php if ($feedbacks && $feedbacks->num_rows > 0): ?>
            <?php while($fb = $feedbacks->fetch_assoc()): ?>
              <div class="review-entry">
                <div class="user">👤 <?= htmlspecialchars($fb['username']) ?> 
                  <span class="stars"><?= str_repeat('★', intval($fb['rating'])) ?></span>
                </div>
                <div class="text"><?= htmlspecialchars($fb['comment']) ?></div>
                <div class="date"><?= date('d F Y', strtotime($fb['created_at'])) ?></div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="review-entry">No feedback yet.</div>
          <?php endif; ?>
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
