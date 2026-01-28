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
?>
<?php
include("dbconn.php");

$conn = new mysqli("localhost", "root", "", 'uninest', 3307);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all pending reservations for houses owned by the logged-in owner
$owner_id = $_SESSION['user_id'];
$sql = "SELECT r.*, u.username, u.email, h.property_name
        FROM Reservation r
        JOIN Property h ON r.property_id = h.property_id
        JOIN users u ON r.user_id = u.user_id
        WHERE r.reservation_status = 'PENDING'
          AND h.owner_id = ?
        ORDER BY r.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservations Request</title>
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="profile.css">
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
      height: calc(100vh - 60px); /* Subtract navbar height */
      position: fixed;
      top: 60px; /* Start below navbar */
      left: 0;
      padding-top: 30px;
      display: flex;
      flex-direction: column;
      box-sizing: border-box;
      z-index: 99; /* Lower than navbar */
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
      padding: 20px 0 0 0; /* Reduced top padding since navbar spacing is handled */
      min-height: calc(100vh - 60px); /* Account for navbar height */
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
      color: #5c3c2f; 
      font-weight: 600;
      margin-bottom: 25px;
    }
    .reservation {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      margin: 15px 0;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      border: 1px solid #f0f0f0;
      transition: box-shadow 0.2s ease;
    }
    .reservation:hover {
      box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    }
    .reservation-info {
      display: flex;
      flex-direction: column;
      gap: 6px;
      flex: 1;
    }
    .reservation-info span {
      font-weight: 600;
      font-size: 16px;
      color: #5c3c2f;
      margin-bottom: 8px;
    }
    .reservation-info small {
      font-size: 13px;
      color: #666;
      line-height: 1.5;
    }
    .accept-btn {
      background: #28a745;
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      color: white;
      font-weight: 500;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.2s ease;
      min-width: 120px;
      text-align: center;
    }
    .accept-btn:hover {
      background: #218838;
    }
    .reject-btn {
      background: #dc3545;
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      color: white;
      font-weight: 500;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.2s ease;
      min-width: 120px;
      text-align: center;
    }
    .reject-btn:hover {
      background: #c82333;
    }
    .view-info-btn {
      background: #3B1E07;
      border: none;
      border-radius: 8px;
      padding: 10px 16px;
      color: white;
      font-weight: 500;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.2s ease;
      min-width: 120px;
      text-align: center;
    }
    .view-info-btn:hover {
      background: #5a2e0a;
    }
    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.4);
    }
    .modal-content {
      background-color: #fff;
      margin: 5% auto;
      padding: 30px;
      border: none;
      border-radius: 15px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    }
    .close {
      color: #999;
      float: right;
      font-size: 24px;
      font-weight: normal;
      cursor: pointer;
      line-height: 1;
      transition: color 0.2s ease;
    }
    .close:hover,
    .close:focus {
      color: #5c3c2f;
      text-decoration: none;
    }
    .student-info {
      text-align: center;
    }
    .student-card-img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      margin: 15px 0;
      box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    }
    .info-item {
      margin: 12px 0;
      padding: 12px;
      background: #f8f9fa;
      border-radius: 8px;
      text-align: left;
      border-left: 3px solid #cd9d91;
    }
    .info-label {
      font-weight: 400;
      color: #5c3c2f;
    }
    @media (max-width: 900px) {
      .sidebar {
        width: 100%;
        max-width: none;
        height: auto;
        position: static;
        border-right: none;
        border-bottom: 3px solid white;
        padding-top: 0;
      }
      .main-content {
        margin-left: 0;
        padding: 20px 0 0 0;
      }
      .container {
        margin: 20px 5vw;
        padding: 15px;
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
    <a href="report.php">ANALYTICS</a>
  </div>

  <div class="main-content">
    <div class="container">
      <h2>Reservations Request</h2>
      <?php if ($result->num_rows === 0): ?>
        <p style="color:#888; text-align:center; margin-top:40px;">No pending reservation requests.</p>
      <?php else: ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="reservation">
            <div class="reservation-info">
              <span><?= htmlspecialchars($row['student_name'] ?: $row['username']) ?></span>
              <small>Reservation ID: <?= htmlspecialchars($row['reservation_id']) ?></small>
              <small>Property: <?= htmlspecialchars($row['property_name']) ?></small>
              <small>Contact: <?= htmlspecialchars($row['contact_number'] ?: 'Not provided') ?></small>
              <small>Email: <?= htmlspecialchars($row['email']) ?></small>
              <small>Status: <?= htmlspecialchars($row['reservation_status']) ?></small>
              <small>From: <?= htmlspecialchars($row['start_date']) ?> To: <?= htmlspecialchars($row['end_date']) ?></small>
              <?php if (!empty($row['student_card_image'])): ?>
                <small>Student Card: Uploaded</small>
              <?php else: ?>
                <small>Student Card: Not provided</small>
              <?php endif; ?>
              <?php if (!empty($row['uni_letter'])): ?>
                <small>Acceptance Letter: Uploaded</small>
              <?php else: ?>
                <small>Acceptance Letter: Not provided</small>
              <?php endif; ?>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px; align-items: center; min-width: 180px;">
              <button class="view-info-btn" onclick="showStudentInfo(<?= $row['reservation_id'] ?>)">View Full Details</button>
              <div style="display: flex; gap: 8px;">
                <form method="post" action="updateStatus.php" style="display:inline;">
                  <input type="hidden" name="reservation_id" value="<?= $row['reservation_id'] ?>">
                  <input type="hidden" name="action" value="accept">
                  <button class="accept-btn" type="submit">Accept</button>
                </form>
                <form method="post" action="updateStatus.php" style="display:inline;">
                  <input type="hidden" name="reservation_id" value="<?= $row['reservation_id'] ?>">
                  <input type="hidden" name="action" value="reject">
                  <button class="reject-btn" type="submit">Reject</button>
                </form>
              </div>
            </div>
          </div>
          
          <!-- Hidden data for modal -->
          <script>
            window.studentData = window.studentData || {};
            window.studentData[<?= $row['reservation_id'] ?>] = {
              username: "<?= htmlspecialchars($row['username']) ?>",
              student_name: "<?= htmlspecialchars($row['student_name'] ?: $row['username']) ?>",
              email: "<?= htmlspecialchars($row['email']) ?>",
              contact_number: "<?= htmlspecialchars($row['contact_number'] ?: 'No contact provided') ?>",
              student_card_image: "<?= htmlspecialchars($row['student_card_image'] ?: '') ?>",
              uni_letter: "<?= htmlspecialchars($row['uni_letter'] ?: '') ?>",
              start_date: "<?= htmlspecialchars($row['start_date']) ?>",
              end_date: "<?= htmlspecialchars($row['end_date']) ?>",
              property_name: "<?= htmlspecialchars($row['property_name']) ?>"
            };
          </script>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Student Info Modal -->
  <div id="studentModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <div class="student-info">
        <h3 style="color: #5c3c2f; margin-bottom: 20px; font-weight: 600;">Student Information</h3>
        <div id="modalContent">
          <!-- Content will be populated by JavaScript -->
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

    document.addEventListener('click', function() {
      dropdownContent.classList.remove('open');
    });

    dropdownContent.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }
});

// Modal functions
function showStudentInfo(reservationId) {
  const modal = document.getElementById('studentModal');
  const modalContent = document.getElementById('modalContent');
  const data = window.studentData[reservationId];
  
  if (data) {
    modalContent.innerHTML = `
      <div style="text-align: center; margin-bottom: 20px;">
        <h4 style="color: #5c3c2f; margin: 0; font-weight: 600;">${data.student_name}</h4>
        <p style="color: #888; margin: 5px 0;">Reservation Request Details</p>
      </div>
      
      <div class="info-item">
        <span class="info-label">Student Name:</span> ${data.student_name}
      </div>
      
      <div class="info-item">
        <span class="info-label">Username:</span> ${data.username}
      </div>
      
      <div class="info-item">
        <span class="info-label">Email:</span> ${data.email}
      </div>
      
      <div class="info-item">
        <span class="info-label">Contact Number:</span> ${data.contact_number}
      </div>
      
      <div class="info-item">
        <span class="info-label">Requested Property:</span> ${data.property_name}
      </div>
      
      <div class="info-item">
        <span class="info-label">Rental Period:</span> 
        <br>From: ${data.start_date} <br>To: ${data.end_date}
      </div>
      
      ${data.student_card_image ? 
        `<div class="info-item">
          <span class="info-label">Student ID Card:</span>
          <div style="text-align: center; margin-top: 10px;">
            <img src="uploads/${data.student_card_image}" alt="Student Card" class="student-card-img" 
                 style="max-width: 100%; max-height: 300px; border: 2px solid #ddd;" 
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <p style="display:none; color:#888; font-style:italic; padding: 20px; background: #f5f5f5; border-radius: 8px;">
              Student card image could not be loaded
            </p>
          </div>
        </div>` : 
        `<div class="info-item">
          <span class="info-label">Student ID Card:</span> 
          <span>Not provided</span>
        </div>`
      }
      
      ${data.uni_letter ? 
        `<div class="info-item">
          <span class="info-label">University Acceptance Letter:</span>
          <div style="text-align: center; margin-top: 10px;">
            <a href="uploads/${data.uni_letter}" target="_blank" 
               style="display: inline-block; padding: 10px 15px; background: #3B1E07; color: white; 
                      text-decoration: none; border-radius: 5px; font-weight: 500; transition: background 0.2s ease;"
               onmouseover="this.style.background='#5a2e0a'" onmouseout="this.style.background='#3B1E07'">
              View Acceptance Letter
            </a>
            <br><small style="color: #666; margin-top: 5px; display: block;">Click to open in new tab</small>
          </div>
        </div>` : 
        `<div class="info-item">
          <span class="info-label">University Acceptance Letter:</span> 
          <span>Not provided</span>
        </div>`
      }
    `;
    modal.style.display = 'block';
  }
}

function closeModal() {
  document.getElementById('studentModal').style.display = 'none';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
  const modal = document.getElementById('studentModal');
  if (event.target == modal) {
    modal.style.display = 'none';
  }
}
</script>
</body>
</html>
