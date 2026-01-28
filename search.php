<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login.'); window.location='login.php';</script>";
    exit;
}
?>
<?php
include 'dbconn.php'; 

if (isset($_GET['keyword'])) {
    $keyword = $conn->real_escape_string($_GET['keyword']);

    $sql = "SELECT * FROM Property 
            WHERE property_name LIKE '%$keyword%' 
            OR address LIKE '%$keyword%'";

    $result = $conn->query($sql);

    echo "<h2>Search Results for '$keyword'</h2>";

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div>";
            echo "<h3>" . $row['property_name'] . "</h3>";
            echo "<p>Location: " . $row['location'] . "</p>";
            echo "<p>Price: RM" . $row['price'] . "</p>";
            echo "<p>Description: " . $row['description'] . "</p>";
            echo "</div><hr>";
        }
    } else {
        echo "No results found.";
    }
}
?>
