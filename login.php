<?php
session_start();
require 'dbconn.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get login input
    $user_id = $_POST['username'];
    $password = $_POST['password'];

    // Prepare query to fetch user by ID
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $user_id); // user_id is likely INT, but "s" works if it's VARCHAR
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check password (plain-text version)
        if ($password === $user['password']) {
            // Set session values
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            error_log("Session role set to: '" . $_SESSION['role'] . "'");

            // Debug: print role value
            error_log("User role: '" . $user['role'] . "'");

            // Redirect by role
            if (trim(strtolower($user['role'])) === 'student') {
                header("Location: StudentHomepage.php");
                exit;
            } else if (trim(strtolower($user['role'])) === 'house owner') {
                header("Location: homepageOwner.php");
                exit;
            }
        } else {
            echo "<script>alert('Invalid password'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('User not found'); window.history.back();</script>";
    }
}
?>



<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniNest Login Page</title>
  <style>
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background: linear-gradient(to right, #fff8e2, #cd9d91);      
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      display: flex;
      background-color: rgba(255, 255, 255, 0.1);
      border: 10px solid #ffffff88;
      padding: 40px 60px;
      border-radius: 12px;
      backdrop-filter: blur(4px);
      gap: 50px;
      align-items: center;
    }

    .login-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 250px;
    }

    .login-section img {
      width: 80px;
      margin-bottom: 20px;
    }

    .login-section input {
      width: 100%;
      padding: 10px 15px;
      margin: 8px 0;
      border-radius: 25px;
      border: 2px solid #5c3c14;
      background: transparent;
    }

    .login-section button,
    .signup-link {
      width: 85%;              /* Make button a bit narrower than input */
      margin-top: 15px;
      padding: 9px 0;          /* Slightly less padding for a smaller button */
      background: #fff;
      color: #5c3c14;
      border: 2px solid #5c3c14;
      border-radius: 25px;
      font-weight: bold;
      font-size: 12px;         
      cursor: pointer;
      transition: background 0.2s, color 0.2s, box-shadow 0.2s;
      box-shadow: 0 2px 8px rgba(92,60,20,0.08);
    }

    .login-section button:hover,
    .signup-link:hover {
      background: #5c3c14;
      color: #fff;
    }

    .login-section .divider {
      width: 100%;
      border-top: 1px solid #000;
      margin: 20px 0 10px;
    }

    .login-section .signup-link {
      margin-top: 5px;
      font-weight: bold;
    }

    .images-section {
      display: flex;
      gap: 20px;
    }

    .images-section img {
      width: 120px;
      height: 300px;
      border-radius: 12px;
      object-fit: cover;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        padding: 30px 20px;
        gap: 30px;
      }

      .images-section {
        flex-wrap: wrap;
        justify-content: center;
      }

      .images-section img {
        width: 100px;
        height: 300px;
      }
	  
	 /* General button style */
    .button-box button {
     padding: 15px 30px;
     font-size: 16px;
     border: none;
     border-radius: 12px;
     box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
     cursor: pointer;
     transition: transform 0.2s ease, background-color 0.3s ease;
     }
	  
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="login-section">
      <img src="images used/uninestlogo.png" alt="UniNest Logo" />
      <form action="" method="POST" style="width: 100%;">
        <input type="text" placeholder="Username" name="username" required />
        <input type="password" placeholder="Password" name="password" required />
        <button type="submit" style="width: 100%;">LOG IN</button>
      </form>
      <div class="divider"></div>
      <p>Don't have an account?</p>
      <button class="signup-link" onclick="window.location.href='signupPage.php'">SIGN UP</button>
    </div>

    <div class="images-section">
      <img src="images used/loginpage1.jpg" alt="Dorm Image 1" />
      <img src="images used/loginpage2.png" alt="Dorm Image 2" />
      <img src="images used/loginpage3.jpg" alt="Dorm Image 3" />
    </div>
  </div>

</body>
</html>