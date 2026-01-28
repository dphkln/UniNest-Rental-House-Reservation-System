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

$owner_id = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "uninest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all payments for houses owned by this owner
$stmt = $conn->prepare("
    SELECT p.*, r.student_name, r.contact_number, r.start_date, r.end_date, 
           h.property_name, u.email, u.username
    FROM Payment p
    JOIN Reservation r ON p.reservation_id = r.reservation_id
    JOIN Property h ON p.property_id = h.property_id
    JOIN users u ON p.user_id = u.user_id
    WHERE h.owner_id = ? AND p.status = 'SUCCESSFUL'
    ORDER BY p.payment_date DESC
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tenants</title>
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

        .tenant-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: box-shadow 0.2s ease;
        }

        .tenant-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        .tenant-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .tenant-name {
            font-size: 18px;
            font-weight: 600;
            color: #3B1E07;
        }

        .payment-status {
            background: #28a745;
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .tenant-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
            text-transform: uppercase;
        }

        .detail-value {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        .payment-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            border-left: 4px solid #28a745;
        }

        .payment-amount {
            font-size: 20px;
            font-weight: 600;
            color: #28a745;
            margin-bottom: 5px;
        }

        .payment-date {
            font-size: 12px;
            color: #666;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: #3B1E07;
            color: white;
        }

        .btn-primary:hover {
            background: #5a2e0a;
        }

        .btn-secondary {
            background: #3B1E07;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a2e0a;
        }

        .no-tenants {
            text-align: center;
            padding: 60px 20px;
            color: #888;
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
            
            .tenant-details {
                grid-template-columns: 1fr;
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

    <div class="sidebar">
        <a href="homepageOwner.php">HOME</a>
        <a href="addNew.php">ADD PROPERTY</a>
        <a href="houselistingOwner.php">PROPERTIES</a>
        <a href="reservationOwner.php">RESERVATIONS</a>
        <a href="tenants.php" class="active">TENANTS</a>
        <a href="report.php">ANALYTICS</a>
    </div>

    <div class="main-content">
        <div class="container">
            <h2>My Tenants</h2>
            
            <?php if ($result->num_rows > 0): ?>
                <?php
                $total_tenants = $result->num_rows;
                $total_revenue = 0;
                $tenants = [];
                while ($row = $result->fetch_assoc()) {
                    $tenants[] = $row;
                    $total_revenue += $row['amount'];
                }
                ?>
                
                <div class="stats-summary">
                    <div class="stat-card">
                        <div class="stat-number"><?= $total_tenants ?></div>
                        <div class="stat-label">Total Tenants</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">RM <?= number_format($total_revenue, 2) ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">RM <?= number_format($total_revenue / $total_tenants, 2) ?></div>
                        <div class="stat-label">Average Payment</div>
                    </div>
                </div>

                <?php foreach ($tenants as $tenant): ?>
                    <div class="tenant-card">
                        <div class="tenant-header">
                            <div class="tenant-name"><?= htmlspecialchars($tenant['student_name'] ?: $tenant['username']) ?></div>
                            <div class="payment-status">PAID</div>
                        </div>
                        
                        <div class="tenant-details">
                            <div class="detail-item">
                                <div class="detail-label">Property</div>
                                <div class="detail-value"><?= htmlspecialchars($tenant['property_name']) ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Email</div>
                                <div class="detail-value"><?= htmlspecialchars($tenant['email']) ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Contact</div>
                                <div class="detail-value"><?= htmlspecialchars($tenant['contact_number'] ?: 'Not provided') ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Rental Period</div>
                                <div class="detail-value"><?= date('d M Y', strtotime($tenant['start_date'])) ?> to <?= date('d M Y', strtotime($tenant['end_date'])) ?></div>
                            </div>
                        </div>
                        
                        <div class="payment-info">
                            <div class="payment-amount">RM <?= number_format($tenant['amount'], 2) ?></div>
                            <div class="payment-date">Paid on <?= date('d M Y, H:i', strtotime($tenant['payment_date'])) ?></div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="payment_receipt.php?payment_id=<?= $tenant['payment_id'] ?>" class="btn btn-primary">View Receipt</a>
                            <a href="mailto:<?= htmlspecialchars($tenant['email']) ?>" class="btn btn-secondary">Contact Tenant</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                
            <?php else: ?>
                <div class="no-tenants">
                    <h3>No paid tenants yet</h3>
                    <p>When students make payments for your properties, they will appear here.</p>
                </div>
            <?php endif; ?>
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
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
