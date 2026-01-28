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

$conn = new mysqli("localhost", "root", "", "uninest", 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$ownerId = $_SESSION['user_id']; // Use the logged-in owner's ID

// Total customers (students who reserved this owner's houses)
$studentResult = $conn->query("
    SELECT COUNT(DISTINCT r.user_id) AS total
    FROM Reservation r
    JOIN Property h ON r.property_id = h.property_id
    WHERE h.owner_id = $ownerId
");
$totalStudents = $studentResult ? $studentResult->fetch_assoc()['total'] : 0;

// Total houses owned by this owner
$houseResult = $conn->query("SELECT COUNT(*) AS total FROM Property WHERE owner_id = $ownerId");
$totalHouses = $houseResult ? $houseResult->fetch_assoc()['total'] : 0;

// Available houses owned by this owner
$availableResult = $conn->query("SELECT COUNT(*) AS total FROM Property WHERE owner_id = $ownerId AND status = 'available'");
$availableHouses = $availableResult ? $availableResult->fetch_assoc()['total'] : $totalHouses;

// Highest requested houses (by number of reservations, for this owner)
$highestRequested = $conn->query(
    "SELECT h.property_name, COUNT(r.reservation_id) AS requests
     FROM Property h
     LEFT JOIN Reservation r ON h.property_id = r.property_id
     WHERE h.owner_id = $ownerId
     GROUP BY h.property_id
     ORDER BY requests DESC
     LIMIT 5"
);

// Lowest requested houses (by number of reservations, for this owner)
$lowestRequested = $conn->query(
    "SELECT h.property_name, COUNT(r.reservation_id) AS requests
     FROM Property h
     LEFT JOIN Reservation r ON h.property_id = r.property_id
     WHERE h.owner_id = $ownerId
     GROUP BY h.property_id
     ORDER BY requests ASC
     LIMIT 5"
);

// Highest rated house (for this owner)
$highestRated = $conn->query(
    "SELECT h.property_name, AVG(f.rating) AS avg_rating
     FROM Property h
     JOIN Feedback f ON h.property_id = f.property_id
     WHERE h.owner_id = $ownerId AND f.rating IS NOT NULL
     GROUP BY h.property_id
     ORDER BY avg_rating DESC
     LIMIT 1"
);

// Lowest rated house (for this owner)
$lowestRated = $conn->query(
    "SELECT h.property_name, AVG(f.rating) AS avg_rating
     FROM Property h
     JOIN Feedback f ON h.property_id = f.property_id
     WHERE h.owner_id = $ownerId AND f.rating IS NOT NULL
     GROUP BY h.property_id
     ORDER BY avg_rating ASC
     LIMIT 1"
);

$highestHouse = $highestRated && $highestRated->num_rows > 0 ? $highestRated->fetch_assoc() : null;
$lowestHouse = $lowestRated && $lowestRated->num_rows > 0 ? $lowestRated->fetch_assoc() : null;

// Prepare data for charts
$highestReqNames = [];
$highestReqCounts = [];
if ($highestRequested) {
  while ($row = $highestRequested->fetch_assoc()) {
    $highestReqNames[] = $row['property_name'];
    $highestReqCounts[] = (int)$row['requests'];
  }
}

$lowestReqNames = [];
$lowestReqCounts = [];
if ($lowestRequested) {
  while ($row = $lowestRequested->fetch_assoc()) {
    $lowestReqNames[] = $row['property_name'];
    $lowestReqCounts[] = (int)$row['requests'];
  }
}

$highestNames = [];
$highestRatings = [];
if ($highestRated) {
  while ($row = $highestRated->fetch_assoc()) {
    $highestNames[] = $row['property_name'];
    $highestRatings[] = round($row['avg_rating'], 2);
  }
}

$lowestNames = [];
$lowestRatings = [];
if ($lowestRated) {
  while ($row = $lowestRated->fetch_assoc()) {
    $lowestNames[] = $row['property_name'];
    $lowestRatings[] = round($row['avg_rating'], 2);
  }
}

$feedbackQuery = "
  SELECT h.property_name, f.comment, f.rating, u.username AS tenant_name, f.feedback_id
  FROM Feedback f
  JOIN Property h ON f.property_id = h.property_id
  JOIN users u ON f.student_id = u.user_id
  WHERE h.owner_id = $ownerId
  ORDER BY f.rating DESC
";
$feedbackResult = $conn->query($feedbackQuery);
$feedbackData = [];
if ($feedbackResult) {
  while ($row = $feedbackResult->fetch_assoc()) {
    $feedbackData[] = $row;
  }
} else {
  echo "<!-- Feedback SQL Error: " . $conn->error . " -->";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
      min-height: 100vh;
    }

    .sidebar {
      width: 220px;
      background-color: #5d3d3d;
      color: white;
      height: calc(100vh - 60px);
      position: fixed;
      top: 60px;
      left: 0;
      padding-top: 30px;
      display: flex;
      flex-direction: column;
      box-sizing: border-box;
      z-index: 99;
    }

    .sidebar a {
      display: block;
      padding: 15px 25px;
      text-decoration: none;
      color: white;
      font-weight: bold;
      border-left: 4px solid transparent;
      border-radius: 7px;
      letter-spacing: 0.5px;
      font-size: 1.08rem;
      transition: background 0.2s, border-left 0.2s, color 0.2s, box-shadow 0.2s, transform 0.2s;
      margin-bottom: 2px;
    }

    .sidebar a:hover, .sidebar a.active {
      background: #cd9d91;
      color: #fff;
      box-shadow: 0 4px 16px rgba(60, 30, 7, 0.18);
      border-left: 4px solid #fff8e2;
      transform: translateY(-2px) scale(1.04);
    }

    .main-content {
      margin-left: 220px;
      padding: 20px 0 0 0;
      min-height: calc(100vh - 60px);
      box-sizing: border-box;
      background: transparent;
    }

    .container {
      max-width: 100%;
      margin: 40px 20px;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      padding: 30px;
      display: block;
    }

    h2 {
      color: #3B1E07;
      font-weight: 600;
      margin-bottom: 25px;
    }

    .stats-summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: #3B1E07;
      color: white;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
    }

    .stat-number {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 5px;
    }

    .stat-label {
      font-size: 14px;
      opacity: 0.9;
    }

    .dashboard {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .dashboard-row {
      display: flex;
      gap: 20px;
    }

    .card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 25px;
      margin-bottom: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: box-shadow 0.2s ease;
      flex: 1;
    }

    .card:hover {
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }

    .card h3 {
      color: #3B1E07;
      font-weight: 600;
      margin-top: 0;
      margin-bottom: 15px;
      font-size: 16px;
    }

    .card canvas {
      width: 100% !important;
      height: 220px !important;
      max-width: 100%;
      display: block;
      margin: 0 auto;
    }

    .rate-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 180px;
      font-size: 1.2em;
    }

    .rate-house-name {
      font-size: 1.3em;
      font-weight: bold;
      color: #3B1E07;
      margin-bottom: 10px;
      margin-top: 10px;
      text-align: center;
    }

    .rate-stars {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
    }

    .feedback-card {
      grid-column: span 2;
      margin-top: 20px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .feedback-title {
      color: #3B1E07;
      font-weight: 600;
      margin-bottom: 15px;
      font-size: 16px;
    }

    .feedback-list {
      max-height: 300px;
      overflow-y: auto;
      padding-right: 5px;
    }

    .feedback-box {
      background: #f8f9fa;
      padding: 15px;
      margin-bottom: 12px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.03);
      border-left: 4px solid #cd9d91;
    }

    .feedback-header {
      font-weight: bold;
      color: #3B1E07;
      font-size: 1.05em;
    }

    .feedback-house {
      font-weight: normal;
      color: #777;
    }

    .feedback-rating {
      margin: 5px 0;
      color: #cd9d91;
    }

    .feedback-comment {
      color: #333;
      font-style: italic;
    }

    .no-feedback {
      color: #3B1E07;
      text-align: center;
      padding: 20px;
    }

    @media (max-width: 900px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: static;
        padding-top: 0;
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .dashboard-row {
        flex-direction: column;
      }
      
      .stats-summary {
        grid-template-columns: 1fr;
      }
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

  <div class="sidebar">
    <a href="homepageOwner.php">HOME</a>
    <a href="addNew.php">ADD PROPERTY</a>
    <a href="houselistingOwner.php">PROPERTIES</a>
    <a href="reservationOwner.php">RESERVATIONS</a>
    <a href="tenants.php">TENANTS</a>
    <a href="report.php" class="active">ANALYTICS</a>
  </div>

  <div class="main-content">
    <div class="container">
      <h2>Analytics Dashboard</h2>
      
      <div class="stats-summary">
        <div class="stat-card">
          <div class="stat-number"><?= $totalStudents ?></div>
          <div class="stat-label">Total Customers</div>
        </div>
        <div class="stat-card">
          <div class="stat-number"><?= $totalHouses ?></div>
          <div class="stat-label">Total Properties</div>
        </div>
        <div class="stat-card">
          <div class="stat-number"><?= $availableHouses ?></div>
          <div class="stat-label">Available Properties</div>
        </div>
      </div>
      <div class="dashboard">
        <div class="dashboard-row">
          <div class="card" style="flex:1; max-width:none;">
            <h3>HIGHEST REQUESTED PROPERTIES</h3>
            <canvas id="highestReqChart" style="width:100%;" height="150"></canvas>
          </div>
        </div>
        <div class="dashboard-row">
          <div class="card rate-card">
            <h3>HIGHEST RATED PROPERTIES</h3>
            <?php if ($highestHouse): ?>
              <div class="rate-house-name"><?= htmlspecialchars($highestHouse['property_name']) ?></div>
              <div class="rate-stars">
                <span style="font-size:2em; color:#cd9d91;">⭐</span>
                <span style="font-size:1.4em; color:#3B1E07; font-weight:bold;">
                  <?= number_format($highestHouse['avg_rating'], 2) ?>/5
                </span>
              </div>
            <?php else: ?>
              <div class="rate-house-name">No data</div>
            <?php endif; ?>
          </div>
          <div class="card rate-card">
            <h3>LOWEST RATED PROPERTIES</h3>
            <?php if ($lowestHouse): ?>
              <div class="rate-house-name"><?= htmlspecialchars($lowestHouse['property_name']) ?></div>
              <div class="rate-stars">
                <span style="font-size:2em; color:#e74c3c;">⭐</span>
                <span style="font-size:1.4em; color:#3B1E07; font-weight:bold;">
                  <?= number_format($lowestHouse['avg_rating'], 2) ?>/5
                </span>
              </div>
            <?php else: ?>
              <div class="rate-house-name">No data</div>
            <?php endif; ?>
          </div>
        </div>
        <!-- Tenant Feedback Card -->
        <div class="card feedback-card">
          <h3 class="feedback-title">Tenant Feedback</h3>
          <?php
            $feedbackQuery = "
              SELECT h.property_name, f.comment, f.rating, u.username AS tenant_name, f.feedback_id
              FROM Feedback f
              JOIN Property h ON f.property_id = h.property_id
              JOIN users u ON f.student_id = u.user_id
              WHERE h.owner_id = $ownerId
              ORDER BY f.rating DESC
            ";
            $feedbackResult = $conn->query($feedbackQuery);
          ?>
          <?php if ($feedbackResult && $feedbackResult->num_rows > 0): ?>
            <div class="feedback-list">
              <?php while ($row = $feedbackResult->fetch_assoc()): ?>
                <div class="feedback-box">
                  <div class="feedback-header">
                    <?= htmlspecialchars($row['tenant_name']) ?> 
                    <span class="feedback-house">on <?= htmlspecialchars($row['property_name']) ?></span>
                  </div>
                  <div class="feedback-rating">⭐ <?= htmlspecialchars($row['rating']) ?>/5</div>
                  <div class="feedback-comment">“<?= htmlspecialchars($row['comment']) ?>”</div>
                </div>
              <?php endwhile; ?>
            </div>
          <?php else: ?>
            <p class="no-feedback">No feedback found for your properties.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Profile Dropdown Start -->
<div class="profile-dropdown">
  <div class="profile-icon" tabindex="0">
    <img src="<?= isset($_SESSION['profilepic']) && $_SESSION['profilepic'] ? htmlspecialchars($_SESSION['profilepic']) : 'images/default-avatar.png' ?>" alt="Profile" style="width:38px;height:38px;border-radius:50%;object-fit:cover;">
  </div>
  <div class="dropdown-content">
    <a href="Profile.php">My Profile</a>
    <a href="logout.php">Logout</a>
  </div>
</div>
<!-- Profile Dropdown End -->

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    new Chart(document.getElementById('highestReqChart').getContext('2d'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($highestReqNames) ?>,
        datasets: [{
          label: 'Requests',
          data: <?= json_encode($highestReqCounts) ?>,
          backgroundColor: '#cd9d91'
        }]
      }
    });

    // new Chart(document.getElementById('highestChart').getContext('2d'), {
    //   type: 'bar',
    //   data: {
    //     labels: <?= json_encode($highestNames) ?>,
    //     datasets: [{
    //       label: 'Rating',
    //       data: <?= json_encode($highestRatings) ?>,
    //       backgroundColor: '#cd9d91'
    //     }]
    //   }
    // });

    // new Chart(document.getElementById('lowestChart').getContext('2d'), {
    //   type: 'bar',
    //   data: {
    //     labels: <?= json_encode($lowestNames) ?>,
    //     datasets: [{
    //       label: 'Rating',
    //       data: <?= json_encode($lowestRatings) ?>,
    //       backgroundColor: '#5c3c59'
    //     }]
    //   }
    // });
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