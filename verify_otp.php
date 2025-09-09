<?php
session_start();
include_once("admin/conection.php");

$msg = "";

// check if email & otp session exist
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_otp'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['verify_otp'])) {
    $otp_entered = $_POST['otp'];

    if ($otp_entered == $_SESSION['reset_otp']) {
        // OTP is correct → allow reset
        $_SESSION['otp_verified'] = true;
        header("Location: reset_password.php");
        exit();
    } else {
        $msg = "<p style='color:red;'>❌ Invalid OTP. Try again!</p>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Verify OTP</title>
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
        <h2>Verify OTP</h2>
        <?php echo $msg; ?>
        <form method="post">
            <input type="text" name="otp" placeholder="Enter OTP" required>
            <button type="submit" name="verify_otp">Verify OTP</button>
        </form>
    </div>
</body>

</html>