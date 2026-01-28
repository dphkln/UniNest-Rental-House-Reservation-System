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
$property_id = $_POST['property_id'] ?? null;
$reservation_id = $_POST['reservation_id'] ?? null;
$amount = $_POST['amount'] ?? null;
$card_number = $_POST['card_number'] ?? null;
$expiry_date = $_POST['expiry_date'] ?? null;
$cvv = $_POST['cvv'] ?? null;
$status = 'SUCCESSFUL';

if (!$property_id || !$reservation_id || !$amount || !$card_number || !$expiry_date || !$cvv) {
    echo "<script>alert('Missing payment information.'); window.history.back();</script>";
    exit();
}

$conn = new mysqli("localhost", "root", "", "uninest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Mask card number for security (only show last 4 digits)
$masked_card = "**** **** **** " . substr(str_replace(' ', '', $card_number), -4);

// Insert payment with credit card info
$stmt = $conn->prepare("
    INSERT INTO Payment (user_id, property_id, reservation_id, amount, status, card_number, payment_date)
    VALUES (?, ?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param("iiidss", $user_id, $property_id, $reservation_id, $amount, $status, $masked_card);

if ($stmt->execute()) {
    $payment_id = $conn->insert_id;
    
    // Check if the reservation is accepted
    $checkRes = $conn->prepare("SELECT reservation_status FROM Reservation WHERE reservation_id = ?");
    $checkRes->bind_param("i", $reservation_id);
    $checkRes->execute();
    $res = $checkRes->get_result();
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (strtoupper($row['reservation_status']) === 'ACCEPTED') {
            // Update house status to 'rented'
            $updateHouse = $conn->prepare("UPDATE Property SET status = 'rented' WHERE property_id = ?");
            $updateHouse->bind_param("i", $property_id);
            $updateHouse->execute();
            $updateHouse->close();
        }
    }
    $checkRes->close();

    // Redirect to receipt page
    echo "<script>alert('Payment successful!'); window.location='payment_receipt.php?payment_id=$payment_id';</script>";
} else {
    echo "<script>alert('Payment failed. Please try again.'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
