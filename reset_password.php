<?php
session_start();
include_once("admin/conection.php");

$msg = "";

// check if otp verified
if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['reset_password'])) {
    $newpass = $_POST['new_password'];
    $confirmpass = $_POST['confirm_password'];
    $email = $_SESSION['reset_email'];

    if ($newpass !== $confirmpass) {
        $msg = "<p style='color:red;'>❌ Passwords do not match!</p>";
    } else {
        $hashed = password_hash($newpass, PASSWORD_BCRYPT);
        $update = $conn->prepare("UPDATE usertbl SET user_password=? WHERE user_email=?");
        $update->bind_param("ss", $hashed, $email);

        if ($update->execute()) {
            $msg = "<p style='color:green;'>✅ Password reset successfully!</p>";

            // clear session
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_otp']);
            unset($_SESSION['otp_verified']);

            header("refresh:2; url=index.php"); // redirect to login
        } else {
            $msg = "<p style='color:red;'>⚠ Something went wrong!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial;
            background: #f8f8f8;
            padding: 40px;
        }

        .box {
            max-width: 400px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #98580b;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #7a3e1d;
        }

        h2 {
            text-align: center;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Reset Password</h2>
        <?php echo $msg; ?>
        <form method="post">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit" name="reset_password">Update Password</button>
        </form>
    </div>
</body>

</html>