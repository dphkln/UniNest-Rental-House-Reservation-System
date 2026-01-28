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

$user_id = $_SESSION['user_id'];



// Add filter logic before fetching houses
$filter = $_GET['filter'] ?? '';
$whereStatus = '';
if ($filter === 'available') {
    $whereStatus = " AND h.status = 'available'";
} elseif ($filter === 'rented') {
    $whereStatus = " AND h.status = 'rented'";
}

// Only select houses owned by the logged-in user
$sql = "SELECT h.*, d.description 
        FROM Property h
        LEFT JOIN PropertyDetails d ON h.property_id = d.property_id
        WHERE h.owner_id = ? $whereStatus";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Listings</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="profile.css">
    <style>
         body {
         font-family: 'Segoe UI', sans-serif;
         margin: 0;
         color: #5d3d3d;
         background: linear-gradient(to right, #fff8e2, #cd9d91);
        }

          .container {
      display: flex;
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
        
    
    .main-content {
  flex: 1;
  margin-left: 220px; /* same as sidebar width */
  padding: 40px 30px 30px 30px;
  min-width: 0;
  box-sizing: border-box;
  max-width: calc(100vw - 220px);
}

@media (max-width: 900px) {
  .main-content {
    margin-left: 0;
    padding: 20px 5vw;
    max-width: 100vw;
  }
}

        .card {
            border: 1px solid #cd9d91;
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            background: #fff;
            box-shadow: 2px 2px 8px rgba(0,0,0,0.1);
        }
        .card img {
            width: 200px;
            height: 150px;
            object-fit: cover;
            margin-right: 20px;
            border-radius: 8px;
        }
        .details {
            flex-grow: 1;
        }
        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .actions form, .actions a {
            display: inline-block;
        }
        .edit-btn, .delete-btn {
         padding: 8px 0;              /* Remove horizontal padding, use only vertical */
         border: none;
         border-radius: 6px;
         color: white;
         cursor: pointer;
         font-size: 15px;
         margin-bottom: 5px;
          width: 110px;
         min-width: 110px;
         max-width: 110px;
         text-align: center;
         text-decoration: none;
         box-sizing: border-box;
          display: inline-block;
       }
        .edit-btn {
            background-color:  #5d3d3d;
        }
        .delete-btn {
            background-color: #e74c3c;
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
            <!-- Add filter buttons at the top of the listing -->
<div style="margin-bottom: 25px; display: flex; gap: 16px;">
    <form method="get" style="display:inline;">
        <input type="hidden" name="filter" value="available">
        <button type="submit" style="padding:14px 32px; border-radius:10px; border:none; background:#5d3d3d; color:#fff; font-weight:bold; font-size:1.1em; letter-spacing:0.5px; cursor:pointer; display:flex; align-items:center; gap:10px;">
            🟢 Available Properties
        </button>
    </form>
    <form method="get" style="display:inline;">
        <input type="hidden" name="filter" value="rented">
        <button type="submit" style="padding:14px 32px; border-radius:10px; border:none; background:#5d3d3d; color:#fff; font-weight:bold; font-size:1.1em; letter-spacing:0.5px; cursor:pointer; display:flex; align-items:center; gap:10px;">
            🔴 Rented Properties
        </button>
    </form>
    <form method="get" style="display:inline;">
        <button type="submit" style="padding:14px 32px; border-radius:10px; border:none; background:#5d3d3d; color:#fff; font-weight:bold; font-size:1.1em; letter-spacing:0.5px; cursor:pointer; display:flex; align-items:center; gap:10px;">
            🏠 All Properties
        </button>
    </form>
</div>
            <?php
            if ($result->num_rows > 0):
                while($row = $result->fetch_assoc()):
                    $imagePath = !empty($row['main_image']) ? 'uploads/' . htmlspecialchars($row['main_image']) : 'uploads/default.png';
?>
            <div class="card">
                <img src="<?= $imagePath ?>" alt="Property Photo">
                <div class="details">
                    <h2><?= htmlspecialchars($row['property_name']) ?></h2>
                    <p><strong>Description:</strong> <?= htmlspecialchars($row['description'] ?? 'No description') ?></p>
                    <p><strong>Price:</strong> RM <?= number_format($row['price'], 2) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($row['address']) ?></p>
                </div>
                <div class="actions">
                    <a href="editHouse.php?property_id=<?= $row['property_id'] ?>" class="edit-btn">Edit</a>
                    <!-- Remove onsubmit from the form, add a class for JS -->
<form method="post" action="bulkDelete.php" class="delete-form" style="margin:0;">
    <input type="hidden" name="property_ids[]" value="<?= $row['property_id'] ?>">
    <button type="button" class="delete-btn">Delete</button>
</form>
                </div>
            </div>
            <?php
                endwhile;
            else:
                echo "<p>No houses found.</p>";
            endif;

$stmt->close();
$conn->close();
            ?>
        </div>
    </div>

    <!-- Custom Delete Confirmation Modal -->
<div id="deleteModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); align-items:center; justify-content:center;">
  <div style="background:#fff8e2; padding:30px 40px; border-radius:12px; box-shadow:0 4px 24px rgba(0,0,0,0.15); text-align:center;">
    <h3 style="color:#e74c3c; margin-bottom:18px;">Delete Property?</h3>
    <p style="margin-bottom:22px;">Are you sure you want to delete this property?</p>
    <button id="confirmDelete" style="background:#e74c3c; color:#fff; border:none; border-radius:6px; padding:8px 22px; margin-right:12px; cursor:pointer;">Yes, Delete</button>
    <button id="cancelDelete" style="background:#5d3d3d; color:#fff; border:none; border-radius:6px; padding:8px 22px; cursor:pointer;">Cancel</button>
  </div>
</div>

<script>
let formToDelete = null;
document.querySelectorAll('.delete-form .delete-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        formToDelete = btn.closest('form');
        document.getElementById('deleteModal').style.display = 'flex';
    });
});
document.getElementById('cancelDelete').onclick = function() {
    document.getElementById('deleteModal').style.display = 'none';
    formToDelete = null;
};
document.getElementById('confirmDelete').onclick = function() {
    if(formToDelete) formToDelete.submit();
};
</script>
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
