<?php
session_start();
require 'dbconn.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    strtolower($_SESSION['role']) !== 'student'
) {
    echo "<script>alert('You must log in as a student to access this page.'); window.location='login.php';</script>";
    exit;
}

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    die("Unauthorized access.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $property_id = intval($_POST['property_id']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Basic validation
    if (!$property_id || !$start_date || !$end_date) {
        die("All fields are required.");
    }

    $stmt = $conn->prepare("INSERT INTO Reservation (user_id, property_id, reservation_start_date, reservation_end_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $property_id, $start_date, $end_date);

    if ($stmt->execute()) {
        echo "<script>alert('Reservation submitted successfully!'); window.location.href='StudentHomepage.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
}

$conn->close();
?>

