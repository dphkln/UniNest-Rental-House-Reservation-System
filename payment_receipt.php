<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    echo "<script>alert('You must log in to access this page.'); window.location='login.php';</script>";
    exit;
}

$payment_id = $_GET['payment_id'] ?? null;
if (!$payment_id) {
    echo "<script>alert('Invalid payment ID.'); window.history.back();</script>";
    exit;
}

$conn = new mysqli("localhost", "root", "", "uninest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get payment details with related information
$stmt = $conn->prepare("
    SELECT p.*, r.student_name, r.contact_number, r.start_date, r.end_date, 
           h.property_name, h.address, h.owner_id, u.email, u.username,
           c.security_depo, c.utility_depo, c.advanced_rent
    FROM Payment p
    JOIN Reservation r ON p.reservation_id = r.reservation_id
    JOIN Property h ON p.property_id = h.property_id
    JOIN users u ON p.user_id = u.user_id
    LEFT JOIN Cost c ON p.property_id = c.property_id
    WHERE p.payment_id = ?
");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Payment not found.'); window.history.back();</script>";
    exit;
}

$payment = $result->fetch_assoc();

// Check if user has permission to view this receipt
$user_role = strtolower($_SESSION['role']);
$can_view = false;

if ($user_role === 'student' && $payment['user_id'] == $_SESSION['user_id']) {
    $can_view = true;
} elseif ($user_role === 'house owner' && $payment['owner_id'] == $_SESSION['user_id']) {
    $can_view = true;
}

if (!$can_view) {
    echo "<script>alert('You do not have permission to view this receipt.'); window.history.back();</script>";
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #fff8e2, #cd9d91);
            padding: 20px;
        }

        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .receipt-header {
            background: #3B1E07;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .receipt-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .receipt-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }

        .receipt-body {
            padding: 30px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            background: #28a745;
            color: white;
            border-radius: 25px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .info-section {
            margin-bottom: 25px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #cd9d91;
        }

        .section-title {
            color: #3B1E07;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #3B1E07;
            font-weight: 500;
            flex: 1;
        }

        .info-value {
            color: #333;
            flex: 2;
            text-align: right;
        }

        .payment-breakdown {
            background: #fff;
            border: 2px solid #cd9d91;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }

        .total-row {
            background: #3B1E07;
            color: white;
            padding: 15px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin-top: 15px;
        }

        .action-buttons {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .btn {
            display: inline-block;
            padding: 0;
            margin: 0 5px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 150px;
            height: 48px;
            line-height: 48px;
            text-align: center;
            box-sizing: border-box;
            vertical-align: top;
            font-size: 14px;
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

        .print-only {
            display: none;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .receipt-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .action-buttons {
                display: none;
            }
            
            .print-only {
                display: block;
            }
        }

        @media (max-width: 600px) {
            .receipt-container {
                margin: 0 10px;
            }
            
            .receipt-header, .receipt-body {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
                gap: 5px;
            }
            
            .info-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <h1>Payment Receipt</h1>
            <p>UniNest Housing Payment</p>
            <p>Receipt #<?= str_pad($payment['payment_id'], 8, '0', STR_PAD_LEFT) ?></p>
        </div>
        
        <div class="receipt-body">
            <div class="status-badge">
                <?= strtoupper($payment['status']) ?>
            </div>
            
            <div class="info-section">
                <div class="section-title">Payment Information</div>
                <div class="info-row">
                    <span class="info-label">Payment ID:</span>
                    <span class="info-value">#<?= str_pad($payment['payment_id'], 8, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Date:</span>
                    <span class="info-value"><?= date('d M Y, H:i', strtotime($payment['payment_date'])) ?></span>
                </div>
                <?php if ($payment['card_number']): ?>
                <div class="info-row">
                    <span class="info-label">Card Number:</span>
                    <span class="info-value"><?= htmlspecialchars($payment['card_number']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div class="info-section">
                <div class="section-title">Student Information</div>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value"><?= htmlspecialchars($payment['student_name'] ?: $payment['username']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?= htmlspecialchars($payment['email']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contact:</span>
                    <span class="info-value"><?= htmlspecialchars($payment['contact_number'] ?: 'Not provided') ?></span>
                </div>
            </div>

            <div class="info-section">
                <div class="section-title">Property Information</div>
                <div class="info-row">
                    <span class="info-label">Property Name:</span>
                    <span class="info-value"><?= htmlspecialchars($payment['property_name']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value"><?= htmlspecialchars($payment['address']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Rental Period:</span>
                    <span class="info-value"><?= date('d M Y', strtotime($payment['start_date'])) ?> to <?= date('d M Y', strtotime($payment['end_date'])) ?></span>
                </div>
            </div>

            <div class="payment-breakdown">
                <div class="section-title">Payment Breakdown</div>
                <div class="info-row">
                    <span class="info-label">Security Deposit:</span>
                    <span class="info-value">RM <?= number_format($payment['security_depo'], 2) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Utility Deposit:</span>
                    <span class="info-value">RM <?= number_format($payment['utility_depo'], 2) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Advanced Rent:</span>
                    <span class="info-value">RM <?= number_format($payment['advanced_rent'], 2) ?></span>
                </div>
                <div class="total-row">
                    Total Paid: RM <?= number_format($payment['amount'], 2) ?>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
                <?php if ($user_role === 'student'): ?>
                    <a href="StudentHomepage.php" class="btn btn-secondary">Back to Homepage</a>
                <?php else: ?>
                    <a href="tenants.php" class="btn btn-secondary">View All Tenants</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
