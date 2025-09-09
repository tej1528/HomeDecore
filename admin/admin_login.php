<?php
// Start session
session_start();
include_once("../admin/conection.php"); // Adjust path if needed

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
  header("Location: ../index.php");
  exit();
}

$error = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $email = isset($_POST['email']) ? trim($_POST['email']) : "";
  $password = isset($_POST['password']) ? trim($_POST['password']) : "";

  if ($email != "" && $password != "") {
    // Fetch admin from database
    $sql = "SELECT * FROM admin_tables WHERE admin_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
      if (password_verify($password, $row['admin_password'])) {
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_name'] = $row['admin_name'];
        $_SESSION['admin_email'] = $row['admin_email'];
        header("Location: adminindex.php");
        exit();
      } else {
        $error = "❌ Invalid password!";
      }
    } else {
      $error = "❌ Email not found!";
    }
    $stmt->close();
  } else {
    $error = "⚠ Please enter both email and password!";
  }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Page</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      background: url("123.jpg") no-repeat center center/cover;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(8px);
      padding: 40px;
      border-radius: 20px;
      text-align: center;
      width: 380px;
      color: #fff;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.35);
    }

    .login-container h1 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .login-container p {
      margin-bottom: 20px;
      font-size: 14px;
      font-weight: 300;
      opacity: 0.9;
    }

    .input-box {
      position: relative;
      margin: 10px 0;
    }

    .input-box input {
      width: 100%;
      padding: 12px 40px;
      border-radius: 30px;
      border: none;
      outline: none;
      font-size: 14px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
    }

    .input-box input::placeholder {
      color: #eee;
      font-weight: 300;
    }

    .input-box i {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      color: #ddd;
    }

    .input-box .fa-user,
    .input-box .fa-lock {
      left: 15px;
    }

    .input-box .fa-eye {
      right: 15px;
      cursor: pointer;
    }

    .login-container .btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 30px;
      background: #ff9f80;
      font-size: 15px;
      font-weight: 500;
      cursor: pointer;
      color: #fff;
      transition: 0.3s;
    }

    .login-container .btn:hover {
      background: #ff7b5c;
    }

    .options {
      display: flex;
      justify-content: space-between;
      margin: 15px 0;
      font-size: 13px;
    }

    .options label {
      display: flex;
      align-items: center;
      gap: 5px;
      font-weight: 300;
    }

    .options a {
      color: #fff;
      text-decoration: none;
      opacity: 0.9;
      font-weight: 300;
    }

    .options a:hover {
      text-decoration: underline;
    }

    .social-login {
      margin-top: 15px;
    }

    .social-login button {
      margin: 5px;
      padding: 10px 20px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 400;
      background: #fff;
      color: #333;
    }

    .social-login button:hover {
      opacity: 0.85;
    }

    .error {
      margin: 10px 0;
      color: #ff7b5c;
      font-size: 14px;
    }
  </style>

  <script>
    // Toggle password visibility
    window.addEventListener('DOMContentLoaded', function () {
      const toggle = document.querySelector('.fa-eye');
      const password = document.querySelector('#password');
      toggle.addEventListener('click', function () {
        if (password.type === "password") {
          password.type = "text";
          toggle.classList.replace("fa-eye", "fa-eye-slash");
        } else {
          password.type = "password";
          toggle.classList.replace("fa-eye-slash", "fa-eye");
        }
      });
    });
  </script>

</head>

<body>
  <div class="login-container">
    <h1>Login Page</h1>
    <p>Have an account?</p>

    <!-- Display Error -->
    <?php if (!empty($error)) {
      echo "<div class='error'>$error</div>";
    } ?>

    <form method="POST" action="">
      <div class="input-box">
        <i class="fa fa-user"></i>
        <input type="email" name="email" placeholder="Email Address" required>
      </div>

      <div class="input-box">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" id="password" placeholder="Password" required>
        <i class="fa fa-eye"></i>
      </div>

      <button type="submit" name="login" class="btn">SIGN IN</button>

      <div class="options">
        <label><input type="checkbox"> Remember Me</label>
        <a href="../forgot_password.php">Forgot Password?</a>
      </div>
    </form>


    <p>—Or—</p>
    <div class="social-login">
      <a href="admin_reg.php"><button type="button">Register Here</button></a>
    </div>
  </div>
</body>

</html>