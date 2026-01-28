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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservation_id = intval($_POST['reservation_id']);
    $action = $_POST['action'];

    if ($action === 'accept') {
        $status = 'ACCEPTED';
    } elseif ($action === 'reject') {
        $status = 'REJECTED';
    } else {
        $status = null;
    }   

    if ($status) {
        $conn = new mysqli("localhost", "root", "", 'uninest', 3307);
        $stmt = $conn->prepare("UPDATE Reservation SET reservation_status = ? WHERE reservation_id = ?");
        $stmt->bind_param("si", $status, $reservation_id);
        if ($stmt->execute()) {
            // If reservation is accepted, update house status to 'rented'
            if ($status === 'ACCEPTED') {
                $house_stmt = $conn->prepare("UPDATE Property SET status = 'rented' WHERE property_id = (SELECT property_id FROM Reservation WHERE reservation_id = ?)");
                $house_stmt->bind_param("i", $reservation_id);
                $house_stmt->execute();
                $house_stmt->close();
            }
            // If reservation is rejected, ensure house remains available
            elseif ($status === 'REJECTED') {
                $house_stmt = $conn->prepare("UPDATE Property SET status = 'available' WHERE property_id = (SELECT property_id FROM Reservation WHERE reservation_id = ?)");
                $house_stmt->bind_param("i", $reservation_id);
                $house_stmt->execute();
                $house_stmt->close();
            }
            header("Location: reservationOwner.php");
            exit;
        } else {
            // handle error
        }
        $stmt->close();
        $conn->close();
    }
}
header("Location: reservationOwner.php");
exit;
?>