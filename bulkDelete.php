<?php
include 'dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['house_ids'])) {
    $ids = $_POST['house_ids'];

    // Prepare delete statements for all related tables
    $stmtReservation = $conn->prepare("DELETE FROM Reservation WHERE house_id = ?");
    $stmtDetails = $conn->prepare("DELETE FROM housedetails WHERE house_id = ?");
    $stmtHouse = $conn->prepare("DELETE FROM House WHERE house_id = ?");

    foreach ($ids as $id) {
        $house_id = intval($id); // Sanitize

        // Delete reservations first
        $stmtReservation->bind_param("i", $house_id);
        $stmtReservation->execute();

        // Then delete from housedetails
        $stmtDetails->bind_param("i", $house_id);
        $stmtDetails->execute();

        // Then delete from House
        $stmtHouse->bind_param("i", $house_id);
        $stmtHouse->execute();
    }

    $stmtReservation->close();
    $stmtDetails->close();
    $stmtHouse->close();
    echo "<script>alert('Selected house listing(s) deleted.'); window.location.href='houselistingOwner.php';</script>";
} else {
    echo "<script>alert('No house listing selected.'); window.location.href='houselistingOwner.php';</script>";
}
?>


