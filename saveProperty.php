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

$uploadDir = "uploads";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $propertyname = $_POST['propertyname'];
    $address = $_POST['address'];
    $facilities = $_POST['facilities'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $imageoneName = $_FILES['imageone']['name'];
    $imageoneTmp = $_FILES['imageone']['tmp_name'];
    $imageonePath = $uploadDir . basename($imageone);

    $imagetwoName = $_FILES['imagetwo']['name'];
    $imagetwoTmp = $_FILES['imagetwo']['tmp_name'];
    $imagetwoPath = $uploadDir . basename($imagetwo);

    if (move_uploaded_file($imageoneTmp, $imageonePath) && move_uploaded_file($imagetwoTmp, $imagetwoPath)) {
        $sql = "INSERT INTO properties (propertyname, address, facilities, price, description, imageone, imagetwo)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $propertyname, $address, $facilities, $price, $description, $imageone, $imagetwo);

        if ($stmt->execute()) {
            echo "<script>alert('New property added successfully!'); window.location.href='addNew.php';</script>";
        } else {
            echo "Database Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error: Image upload failed.";
    }

    $conn->close();
}
?>
