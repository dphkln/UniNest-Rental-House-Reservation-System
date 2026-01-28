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

// Get latest accepted reservation for this user with all details
$resStmt = $conn->prepare("SELECT r.reservation_id, r.property_id, r.start_date, r.end_date, r.student_name, r.contact_number, h.property_name, u.email, u.username FROM Reservation r JOIN Property h ON r.property_id = h.property_id JOIN users u ON r.user_id = u.user_id WHERE r.user_id = ? AND r.reservation_status = 'ACCEPTED' ORDER BY r.reservation_id DESC LIMIT 1");
$resStmt->bind_param("i", $user_id);
$resStmt->execute();
$resResult = $resStmt->get_result();

if ($resResult->num_rows === 0) {
    die("❌ No accepted reservation found for this user.");
}

$resRow = $resResult->fetch_assoc();
$reservation_id = $resRow['reservation_id'];
$property_id = $resRow['property_id'];
$property_name = $resRow['property_name'];
$student_name = $resRow['student_name'];
$contact_number = $resRow['contact_number'];
$email = $resRow['email'];
$username = $resRow['username'];
$start_date = $resRow['start_date'];
$end_date = $resRow['end_date'];
$resStmt->close();

// Get cost info for this house
$costStmt = $conn->prepare("SELECT security_depo, utility_depo, advanced_rent FROM Cost WHERE property_id = ?");
$costStmt->bind_param("i", $property_id);
$costStmt->execute();
$costResult = $costStmt->get_result();

if ($costResult->num_rows === 0) {
    die("❌ No cost information found for this house.");
}

$cost = $costResult->fetch_assoc();
$security = $cost['security_depo'];
$utility = $cost['utility_depo'];
$rent = $cost['advanced_rent'];
$total = $security + $utility + $rent;

$costStmt->close();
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
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fff8e2, #cd9d91);
      padding: 20px;
    }      

    .container { 
        max-width: 700px;
        margin: 20px auto; 
        background: white; 
        padding: 40px; 
        border-radius: 15px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.15); 
        border: 1px solid #e0e0e0;
    }

    .receipt-header {
        text-align: center;
        border-bottom: 2px solid #cd9d91;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .receipt-header h1 {
        color: #5c3c2f;
        margin: 0;
        font-size: 28px;
        font-weight: 600;
    }

    .receipt-header p {
        color: #666;
        margin: 5px 0 0 0;
        font-size: 14px;
    }

    .student-info, .property-info, .payment-breakdown {
        margin-bottom: 25px;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #cd9d91;
    }

    .section-title {
        color: #5c3c2f;
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 15px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 8px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .info-label {
        color: #5c3c2f;
        font-weight: 500;
    }

    .info-value {
        color: #333;
    }

    .total-amount {
        background: #5c3c2f;
        color: white;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        font-size: 18px;
        font-weight: 600;
        margin: 20px 0;
    }

    .payment-form {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        border: 2px solid #cd9d91;
        margin-top: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #5c3c2f;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .form-group input:focus {
        outline: none;
        border-color: #cd9d91;
        box-shadow: 0 0 0 2px rgba(205, 157, 145, 0.2);
    }

    .form-row {
        display: flex;
        gap: 15px;
    }

    .form-row .form-group {
        flex: 1;
    }

    .btn { 
        width: 100%;
        padding: 15px 30px; 
        background: #28a745; 
        color: white; 
        font-weight: 600; 
        border: none;
        border-radius: 10px;
        cursor: pointer;
        margin-top: 20px;
        font-size: 16px;
        transition: background 0.2s ease;
    }

    .btn:hover { 
        background: #218838; 
    }

    .btn:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .required {
        color: #dc3545;
    }

    @media (max-width: 600px) {
        .container {
            margin: 10px;
            padding: 20px;
        }
        
        .form-row {
            flex-direction: column;
            gap: 0;
        }
    }
    </style>
</head>
<body>
    <div class="container">
        <div class="receipt-header">
            <h1>Payment</h1>
            <p>Reservation Payment Details</p>
            <p>Receipt #<?= str_pad($reservation_id, 6, '0', STR_PAD_LEFT) ?> | <?= date('Y-m-d H:i:s') ?></p>
        </div>

        <div class="student-info">
            <div class="section-title">Student Information</div>
            <div class="info-row">
                <span class="info-label">Name:</span>
                <span class="info-value"><?= htmlspecialchars($student_name ?: $username) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?= htmlspecialchars($email) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact:</span>
                <span class="info-value"><?= htmlspecialchars($contact_number ?: 'Not provided') ?></span>
            </div>
        </div>

        <div class="property-info">
            <div class="section-title">Property Information</div>
            <div class="info-row">
                <span class="info-label">Property:</span>
                <span class="info-value"><?= htmlspecialchars($property_name) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Reservation Period:</span>
                <span class="info-value"><?= htmlspecialchars($start_date) ?> to <?= htmlspecialchars($end_date) ?></span>
            </div>
        </div>

        <div class="payment-breakdown">
            <div class="section-title">Payment Breakdown</div>
            <div class="info-row">
                <span class="info-label">Security Deposit:</span>
                <span class="info-value">RM <?= number_format($security, 2) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Utility Deposit:</span>
                <span class="info-value">RM <?= number_format($utility, 2) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Advanced Rent:</span>
                <span class="info-value">RM <?= number_format($rent, 2) ?></span>
            </div>
        </div>

        <div class="total-amount">
            Total Amount: RM <?= number_format($total, 2) ?>
        </div>

        <form action="payment_process.php" method="POST" id="paymentForm">
            <input type="hidden" name="user_id" value="<?= $user_id ?>">
            <input type="hidden" name="property_id" value="<?= $property_id ?>">
            <input type="hidden" name="reservation_id" value="<?= $reservation_id ?>">
            <input type="hidden" name="amount" value="<?= $total ?>">

            <div class="payment-form">
                <div class="section-title">Credit Card Payment</div>
                
                <div class="form-group">
                    <label for="card_number">Card Number <span class="required">*</span></label>
                    <input type="text" name="card_number" id="card_number" required maxlength="19" placeholder="1234 5678 9012 3456">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date <span class="required">*</span></label>
                        <input type="text" name="expiry_date" id="expiry_date" required maxlength="5" placeholder="MM/YY">
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV <span class="required">*</span></label>
                        <input type="text" name="cvv" id="cvv" required maxlength="4" placeholder="123">
                    </div>
                </div>

                <button class="btn" type="submit" id="payBtn">Pay Now - RM <?= number_format($total, 2) ?></button>
            </div>
        </form>
    </div>

    <script>
    // Format card number input
    document.getElementById('card_number').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        if (formattedValue !== value) {
            e.target.value = formattedValue;
        }
    });

    // Format expiry date input
    document.getElementById('expiry_date').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    // CVV numbers only
    document.getElementById('cvv').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });

    // Form validation
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
        const expiryDate = document.getElementById('expiry_date').value;
        const cvv = document.getElementById('cvv').value;

        if (cardNumber.length < 13 || cardNumber.length > 19) {
            alert('Please enter a valid card number');
            e.preventDefault();
            return;
        }

        if (!/^\d{2}\/\d{2}$/.test(expiryDate)) {
            alert('Please enter a valid expiry date (MM/YY)');
            e.preventDefault();
            return;
        }

        if (cvv.length < 3 || cvv.length > 4) {
            alert('Please enter a valid CVV');
            e.preventDefault();
            return;
        }

        if (!confirm('Proceed with payment of RM <?= number_format($total, 2) ?>?')) {
            e.preventDefault();
            return;
        }
    });
    </script>
</body>
</html>





