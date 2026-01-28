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

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "uninest";

$conn = new mysqli($host, $username, $password, $database, 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check login
if (!isset($_SESSION['user_id'])) {
    die("Please log in to submit feedback.");
}

$user_id = $_SESSION['user_id'];

// Get property_id from URL or POST
$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : (isset($_POST['property_id']) ? intval($_POST['property_id']) : 0);

// Fetch house name
$property_name = '';
if ($property_id) {
    $stmt = $conn->prepare("SELECT property_name FROM Property WHERE property_id = ?");
    $stmt->bind_param("i", $property_id);
    $stmt->execute();
    $stmt->bind_result($property_name);
    $stmt->fetch();
    $stmt->close();
}

// Fetch user info
$username = '';
$stmt = $conn->prepare("SELECT username FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();

// Handle feedback
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = htmlspecialchars(trim($_POST['message']));
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

    $sql = "INSERT INTO Feedback (student_id, property_id, rating, comment) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $user_id, $property_id, $rating, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Feedback submitted successfully!'); window.location='feedback.php?property_id=$property_id';</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . addslashes($stmt->error) . "');</script>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Helvetica', Arial, sans-serif;
            background: linear-gradient(to right, #fff8e2, #cd9d91);
        }
        .container {
            background: #fff;
            padding: 40px 32px 30px 32px;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.10);
            max-width: 430px;
            width: 100%;
            margin: 40px auto 0 auto;
            box-sizing: border-box;
            display: block;
        }
        h2 {
            margin-bottom: 25px;
            color: #5c3c2f;
            font-size: 2rem;
            letter-spacing: 1px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .form-group label {
            margin-bottom: 7px;
            font-weight: 500;
            color: #3B1E07;
            font-size: 1rem;
        }
        .form-group input, .form-group textarea {
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            background: #f9f6f2;
            width: 100%;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
        }
        button[type="submit"] {
            margin-top: 10px;
            width: 100%;
            padding: 12px;
            background-color: #5c3c2f;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        button[type="submit"]:hover {
            background-color: #cd9d91;
        }
        .star-rating {
            direction: rtl;
            display: flex;
            justify-content: space-between; /* spread stars across full width */
            gap: 0;
            width: 100%; /* make it as wide as the input box */
            margin-bottom: 0;
        }
        .star-rating input[type="radio"] {
            display: none;
        }
        .star-rating label {
            flex: 1 1 0;
            text-align: center;
            font-size: 2rem;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
        }
        .star-rating input[type="radio"]:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #FFD700;
        }
        .rating-row {
            flex-direction: row;
            align-items: center;
            display: flex;
            gap: 10px;
        }
        .rating-row label {
            margin-bottom: 0;
            min-width: 60px;
        }
        @media (max-width: 600px) {
            .container {
                padding: 20px 5vw;
                max-width: 98vw;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="feedback.php?property_id=<?= $property_id ?>" style="display:inline-block; margin-bottom:18px; background:#5c3c2f; color:#fff; padding:8px 18px; border-radius:24px; text-decoration:none; font-weight:bold; font-size:1.1rem;">
            Go Back
        </a>
        <h2>Submit Feedback</h2>
        <form method="POST" action="" autocomplete="off" style="width:100%;">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" value="<?= htmlspecialchars($username) ?>" readonly>
            </div>
            <div class="form-group rating-row">
                <label for="rating" style="margin-bottom:0; margin-right:12px;">Rating:</label>
                <div class="star-rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" required>
                        <label for="star<?= $i ?>" title="<?= $i ?> stars">&#9733;</label>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="form-group">
                <label>House Name:</label>
                <input type="text" value="<?= htmlspecialchars($property_name) ?>" readonly>
                <input type="hidden" name="property_id" value="<?= $property_id ?>">
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea name="message" rows="5" required></textarea>
            </div>
            <button type="submit">Submit Feedback</button>
        </form>
    </div>
</body>
</html>
