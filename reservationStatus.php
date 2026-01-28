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

$user_id = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "uninest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all reservations for this student
$stmt = $conn->prepare("SELECT reservation_id, property_id, reservation_status, start_date, end_date 
                        FROM Reservation 
                        WHERE user_id = ? 
                        ORDER BY reservation_id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Status</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #fff8e2, #cd9d91);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: #fff;
            padding: 40px 35px 30px 35px;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.10);
            max-width: 420px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .status-label {
            font-size: 2rem;
            font-weight: bold;
            color: #5c3c2f;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }
        .status {
            font-size: 2.5rem;
            margin: 18px 0 10px 0;
        }
        .note {
            margin-top: 18px;
            color: #388e3c;
            font-weight: bold;
            background: #e6f9e6;
            padding: 10px 18px;
            border-radius: 8px;
        }
        .btn {
            background: #3B1E07;
            color: white;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            margin-top: 22px;
            font-size: 1rem;
            font-weight: bold;
            border: none;
            transition: background 0.2s;
            cursor: pointer;
            width: 220px;
            text-align: center;
            box-sizing: border-box;
        }
        .btn:hover {
            background: #5a2e0a;
        }
        .info-row {
            width: 100%;
            margin-bottom: 10px;
            font-size: 1.08rem;
            color: #3B1E07;
            text-align: left;
        }
        .status-pill {
            padding: 8px 22px;
            border-radius: 10px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
        }
        .status-pill.accepted {
            color: #fff;
            background: #388e3c; /* Dark green */
        }
        .status-pill.rejected {
            color: #fff;
            background: #c0392b; /* Dark red */
        }
        .status-pill.pending {
            color: #fff;
            background: #b97c6d; /* Dark brown */
        }
        .status-icon {
            width: 32px;
            height: 32px;
            vertical-align: middle;
        }
        .status-pill,
        .note {
            min-width: 220px;
            box-sizing: border-box;
            text-align: center;
            justify-content: center;
        }
        .reservation-container {
            background: #fff8e2;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            margin-bottom: 22px;
            padding: 22px 18px 18px 18px;
            width: 100%;
            max-width: 370px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        @media (max-width: 600px) {
            .container {
                padding: 20px 8px 18px 8px;
                max-width: 98vw;
            }
            .status-label { font-size: 1.3rem; }
            .status { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="status-label">Reservation Status</div>
        <?php if ($result->num_rows > 0): 
            $row = $result->fetch_assoc();
            $reservation_id = $row['reservation_id'];
            $property_id = $row['property_id'];
            $status = strtoupper($row['reservation_status']);
            $start_date = $row['start_date'];
            $end_date = $row['end_date'];

            // Get property name using property_id
            $property_name = '';
            $propertyStmt = $conn->prepare("SELECT property_name FROM Property WHERE property_id = ?");
            $propertyStmt->bind_param("i", $property_id);
            $propertyStmt->execute();
            $propertyResult = $propertyStmt->get_result();
            if ($propertyResult && $propertyResult->num_rows > 0) {
                $propertyRow = $propertyResult->fetch_assoc();
                $property_name = $propertyRow['property_name'];
            }
            $propertyStmt->close();

            // Check payment for this reservation (now includes reservation_id)
            $hasPaid = false;
            $paymentId = null;
            $payStmt = $conn->prepare("SELECT payment_id FROM Payment WHERE user_id = ? AND property_id = ? AND reservation_id = ? AND status = 'SUCCESSFUL'");
            $payStmt->bind_param("iii", $user_id, $property_id, $reservation_id);
            $payStmt->execute();
            $payResult = $payStmt->get_result();
            if ($payResult->num_rows > 0) {
                $hasPaid = true;
                $paymentRow = $payResult->fetch_assoc();
                $paymentId = $paymentRow['payment_id'];
            }
            $payStmt->close();
        ?>
            <div class="reservation-container">
                <div><strong>Reservation ID:</strong> <?= htmlspecialchars($reservation_id) ?></div>
                <div><strong>Property:</strong> <?= htmlspecialchars($property_name) ?></div>
                <div><strong>Start:</strong> <?= htmlspecialchars($start_date) ?> | <strong>End:</strong> <?= htmlspecialchars($end_date) ?></div>
                <div class="status">
                    <?php if ($status === 'ACCEPTED'): ?>
                        <span class="status-pill accepted">
                            <img src="reservationStatus image/accepted.png" alt="Accepted" class="status-icon">
                            Accepted
                        </span>
                    <?php elseif ($status === 'REJECTED'): ?>
                        <span class="status-pill rejected">
                            <img src="reservationStatus image/rejected.png" alt="Rejected" class="status-icon">
                            Rejected
                        </span>
                    <?php else: ?>
                        <span class="status-pill pending">
                            <img src="reservationStatus image/pending.png" alt="Pending" class="status-icon">
                            Pending
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($status === 'ACCEPTED' && !$hasPaid): ?>
                    <a href="payment_form.php?property_id=<?= urlencode($property_id) ?>&reservation_id=<?= urlencode($reservation_id) ?>" class="btn">Proceed to Payment</a>
                <?php elseif ($status === 'ACCEPTED' && $hasPaid): ?>
                    <a href="payment_receipt.php?payment_id=<?= urlencode($paymentId) ?>" class="btn">View Receipt</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div>No reservations found.</div>
        <?php endif; ?>
        <br><a href="StudentHomepage.php" class="btn">Back to Homepage</a>
    </div>
</body>
</html>
<?php
?>
