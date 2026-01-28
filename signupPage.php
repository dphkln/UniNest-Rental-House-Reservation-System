<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'dbconn.php';

    $role = $_POST['role'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $npassword = $_POST['npassword'];
    $cpassword = $_POST['cpassword'];

    if ($npassword !== $cpassword) {
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit;
    }

    // Check if username or email already exists
    $check = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username or email already exists.'); window.history.back();</script>";
        exit;
    }

    // Insert user without hashing password
    $stmt = $conn->prepare("INSERT INTO users (role, username, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $role, $username, $email, $npassword);

    if ($stmt->execute()) {
        echo "<div style='
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            font-family:Segoe UI,Arial,sans-serif;
            font-size:1.5rem;
            color:#5c3c14;
            background:linear-gradient(to bottom right,#fff8e2,#cd9d91);
        '>
            Thank you for signing up! Redirecting to login...
        </div>
        <meta http-equiv='refresh' content='2;url=login.php'>";
        exit;
    } else {
        echo "Error inserting data: " . $stmt->error;
    }

    $stmt->close();
    $check->close();
    $conn->close();
}
?>



<html>
<head>
  <title>UniNest Sign Up</title>
  <style>
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background: linear-gradient(to bottom right, #fff8e2, #cd9d91);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding-top: 40px;   /* Add space at the top */
      padding-bottom: 40px;/* Add space at the bottom */
      box-sizing: border-box;
    }

    .signup-container {
      background-color: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      width: 95vw;           /* More responsive width */
      min-width: 320px;      /* Wider minimum */
      max-width: 600px;      /* Wider maximum */
      box-sizing: border-box;
      margin-top: 40px;
      margin-bottom: 40px;
    }

    @media (max-width: 500px) {
      .signup-container {
        padding: 18px 6px;
        width: 98vw;
        min-width: 0;
        max-width: 99vw;
      }
    }

    h2 {
      text-align: center;
      color: #5c3c14; 
    }

    label {
      display: block;
      margin: 15px 0 5px;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 10px;
      border: 2px solid #5c3c14;
      border-radius: 8px;
      background: #fff;
      color: #5c3c14;
      font-size: 15px;
      margin-bottom: 8px;
    }

    input:focus, select:focus {
      outline: none;
      border-color: #3b1e07;
    }

    button, input[type="reset"] {
      background-color: #5c3c14;
      color: #fff;
      border: none;
      padding: 12px;
      margin-top: 20px;
      width: 100%;
      border-radius: 25px;
      cursor: pointer;
      font-size: 15px;
      font-weight: bold;
      transition: background 0.2s, color 0.2s;
    }

    button:hover, input[type="reset"]:hover {
      background-color: #3b1e07;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <h2>Sign Up Account</h2>
    <form action="signupPage.php" method="POST">
    <label for="role">Are you a</label>
    <select id="role" name="role" required>
     <option value="" disabled selected hidden>Select your role</option>
     <option value="student">Student</option>
     <option value="house owner">Property Owner</option>
    </select>

   <label for="username">Username</label>
   <input type="text" id="username" name="username" required />

   <label for="email">Email Address</label>
   <input type="email" id="email" name="email" required oninvalid="this.setCustomValidity('Please enter a valid email address.')" oninput="this.setCustomValidity('')" />

    <label for="npassword">Create Password</label>
    <input type="text" id="npassword" name="npassword" required minlength="6"/>

    <label for="cpassword">Confirm Password</label>
    <input type="text" id="cpassword" name="cpassword" required minlength="6"/>

   <br><br><br>

   <input type="reset" value="Reset"><br>
   <button type="submit">Sign Up</button>
   </form>
  </div>
</body>
</html>
