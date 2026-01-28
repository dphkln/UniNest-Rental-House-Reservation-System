<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login.'); window.location='login.php';</script>";
    exit;
}

include 'dbconn.php';

$userId = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo '<div style="color:red;text-align:center;margin-top:40px;">User not found in database. Please contact admin.</div>';
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $newUsername = trim($_POST['username'] ?? '');
    $newEmail = trim($_POST['email'] ?? '');
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (empty($newUsername)) $errors[] = "Username cannot be empty.";
    if (empty($newEmail) || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (!empty($newPassword) && $newPassword !== $confirmPassword) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        if (!empty($newPassword)) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username = ?, email = ?, password = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $newUsername, $newEmail, $hashedPassword, $userId);
        } else {
            $sql = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $newUsername, $newEmail, $userId);
        }
        if ($stmt->execute()) {
            echo "<script>alert('Profile updated successfully.'); window.location='Profile.php';</script>";
            exit;
        } else {
            echo "<div style='color:red; text-align:center;'>Failed to update profile.</div>";
        }
        $stmt->close();
    } else {
        echo "<div style='color:red; text-align:center;'><ul>";
        foreach ($errors as $error) echo "<li>" . htmlspecialchars($error) . "</li>";
        echo "</ul></div>";
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #fff8e2, #cd9d91);
            min-height: 100vh;
            margin: 0;
            padding: 30px;
        }
        .profile-container {
            max-width: 500px;
            margin: auto;
            min-height: 85vh;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .profile-container h2 {
            margin-bottom: 20px;
            color: #5d3d3d;
        }
        .back-home {
            text-align: left;
            margin-bottom: 10px;
            /* Remove background color for original style */
            background: none;
        }
        .back-home a {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            background: #3b1e07;      /* dark brown */
            color: #fff;              /* white text */
            transition: background-color 0.3s;
            display: inline-block;
        }
        .back-home a:hover {
            background: #5d3d3d;
        }

        form {
            text-align:left; max-width:400px; margin:auto;
        }
        label { font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 8px; margin-bottom: 12px; border-radius: 6px; border: 1px solid #ccc;
        }
        button {
            background: #3b1e07;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #5d3d3d;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="back-home">
            <a href="Profile.php">← Back to Profile</a>
        </div>
        <h2>Edit Profile</h2>
        <form method="post">
            <label>Username:</label><br>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br>

            <label>Email:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>

            <label>New Password: </label><br>
            <input type="password" name="password" required minlength="6"><br>

            <label>Confirm New Password:</label><br>
            <input type="password" name="confirm_password" required minlength="6"><br>

            <button type="submit" name="update_profile">Update Profile</button>
        </form>
    </div>
</body>
</html>