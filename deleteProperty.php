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
include 'dbconn.php';

if (!isset($_GET['id'])) {
    die("No property selected to delete.");
}

$id = intval($_GET['id']);

// Delete image file first 
$result = $conn->query("SELECT image1 FROM properties WHERE id=$id");
if ($row = $result->fetch_assoc()) {
    $image = $row['image1'];
    if (file_exists("uploads/$image")) {
        unlink("uploads/$image");
    }
}

// Delete from DB
$sql = "DELETE FROM properties WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    echo "<script>alert('House listing deleted successfully!'); window.location='property-list.php';</script>";
} else {
    echo "Error deleting house listing: " . $conn->error;
}
?>
