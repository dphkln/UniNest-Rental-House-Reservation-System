<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login.'); window.location='login.php';</script>";
    exit;
}
?>

<?php
include 'dbconn.php';

$userId = $_SESSION['user_id'];

if (!$userId) {
    echo "<script>alert('User not found.'); window.location='login.php';</script>";
    exit;
}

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

// Set home page link based on role
$role = strtolower($user['role']);
if ($role === 'student') {
    $homeLink = 'StudentHomepage.php';
} elseif ($role === 'house owner') {
    $homeLink = 'homepageOwner.php';  
} else {
    $homeLink = 'StudentHomepage.php'; 
}

// Process update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $newUsername = trim($_POST['username'] ?? '');
    $newEmail = trim($_POST['email'] ?? '');
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $errors = [];

    // Basic validation
    if (empty($newUsername)) {
        $errors[] = "Username cannot be empty.";
    }
    if (empty($newEmail) || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (!empty($newPassword) && $newPassword !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        // Prepare update query
        if (!empty($newPassword)) {
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username = ?, email = ?, password = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $newUsername, $newEmail, $hashedPassword, $userId);
        } else {
            // Update without password
            $sql = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $newUsername, $newEmail, $userId);
        }

        if ($stmt->execute()) {
            // Refresh user data after update
            $stmt->close();

            $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            echo "<div style='color:green; text-align:center;'>Profile updated successfully.</div>";
        } else {
            echo "<div style='color:red; text-align:center;'>Failed to update profile.</div>";
        }
    } else {
        // Show errors
        echo "<div style='color:red; text-align:center;'><ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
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
        }
        .back-home a {
            text-decoration: none;
            background-color: #3b1e07;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .back-home a:hover {
            background-color: #3b1e07;
        }
        .info {
            margin: 20px 0;
            font-size: 16px;
            text-align: left;
            padding: 0 20px;
        }
        .info p {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        .info strong {
            color: #5d3d3d;
        }
        .info span {
            text-align: right;
        }
        .role-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 8px;
            background-color: #4a6fa5;
            color: white;
        }
        .delete-btn {
            background: #c0392b;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 30px;
            width: 50%;
        }
    </style>
    <script>
    function confirmDeleteAccount() {
        return confirm("Are you sure you want to delete your account? This action cannot be undone!");
    }
    </script>
</head>
<body>
    <div class="profile-container">
        <div class="back-home">
            <a href="<?= $homeLink ?>">🏠 Back to Home</a>
        </div>
        <h2>👤 My Profile</h2>
        <div class="info">
            <p>
                <strong>Username:</strong>
                <span>
                    <?= htmlspecialchars($user['username']) ?>
                    <span class="role-badge"><?= strtoupper($role) ?></span>
                </span>
            </p>
            <p><strong>Email:</strong> <span><?= htmlspecialchars($user['email']) ?></span></p>
            <p><strong>Account Type:</strong> <span><?= ucfirst($role) ?></span></p>
            <?php if ($role === 'student'): ?>
                <!-- Student-specific info (optional) -->
                <!-- <p><strong>Student ID:</strong> <span><?= htmlspecialchars($user['student_id'] ?? '') ?></span></p> -->
            <?php elseif ($role === 'house owner'): ?>
                <!-- Owner-specific info (optional) -->
                <!-- <p><strong>Owner ID:</strong> <span><?= htmlspecialchars($user['owner_id'] ?? '') ?></span></p> -->
            <?php endif; ?>
        </div>
        <!-- Delete Account Button -->
        <form method="post" onsubmit="return confirmDeleteAccount();">
            <button type="submit" name="delete_account" class="delete-btn">
                Delete Account
            </button>

            <?php
            if (isset($_POST['delete_account'])) {
                // Delete all reservations for this user first
                $stmt = $conn->prepare("DELETE FROM reservation WHERE user_id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $stmt->close();

                // Now delete the user
                $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
                $stmt->bind_param("i", $userId);
                if ($stmt->execute()) {
                    session_destroy();
                    echo "<script>alert('Your account has been deleted.'); window.location='login.php';</script>";
                    exit;
                } else {
                    echo "<script>alert('Failed to delete account.');</script>";
                }
                $stmt->close();
            }
            ?>
        </form>
        <!-- Edit Profile Button -->
        <form action="editProfile.php" method="get" style="margin-top: 24px;">
            <button type="submit" class="delete-btn" style="background: #3b1e07; margin-top: 0;">
                Edit Profile
            </button>
        </form>
    </div>
</body>
</html>
