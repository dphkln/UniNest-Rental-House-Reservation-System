<?php
session_start();
// Only log out if the user is logged in
if (isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
} else {
    // If not logged in, redirect to login page directly
    header("Location: login.php");
    exit;
}
?>
<a href="logout.php">Logout</a>