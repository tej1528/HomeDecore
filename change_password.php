<?php
session_start();
include_once("admin/conection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: logindetail/log.php");
    exit();
}

$msg = "";

if (isset($_POST['change_password'])) {
    $uid = $_SESSION['user_id'];
    $current = $_POST['current_password'];
    $newpass = $_POST['new_password'];
    $confirmpass = $_POST['confirm_password'];

    // check confirm password
    if ($newpass !== $confirmpass) {
        $msg = "<p style='color:red;'>❌ New password & Confirm password do not match!</p>";
    } else {
        // get user current password from DB
        $sql = "SELECT user_password FROM usertbl WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($current, $user['user_password'])) {
            // update new password
            $hashed = password_hash($newpass, PASSWORD_BCRYPT);
            $update = $conn->prepare("UPDATE usertbl SET user_password=? WHERE user_id=?");
            $update->bind_param("si", $hashed, $uid);
            if ($update->execute()) {
                $msg = "<p style='color:green;'>✅ Password updated successfully!</p>";
            } else {
                $msg = "<p style='color:red;'>⚠ Something went wrong, try again!</p>";
            }
        } else {
            $msg = "<p style='color:red;'>❌ Current password is incorrect! 
                    <a href='forgot_password.php' style='color:#98580b;font-weight:bold;'>Forgot Password?</a></p>";
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Change Password</title>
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

        .forgot-link {
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        .forgot-link a {
            color: #98580b;
            text-decoration: none;
            font-weight: bold;
        }

        .forgot-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Change Password</h2>
        <?php echo $msg; ?>
        <form method="post">
            <input type="password" name="current_password" placeholder="Current Password (leave blank if forgotten)">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit" name="change_password">Update Password</button>
        </form>
        <div class="forgot-link">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>
</body>

</html>