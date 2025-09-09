<?php
session_start();
include_once("admin/conection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$msg = "";

if (isset($_POST['send_otp'])) {
    $email = $_POST['email'];

    // check user exists
    $sql = "SELECT * FROM usertbl WHERE user_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_email'] = $email;

        // send email via PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'psthomedecor@gmail.com'; // 🔹 your Gmail
            $mail->Password = 'jfwzcltywssaoiqt';        // 🔹 App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // email content
            $mail->setFrom('psthomedecor@gmail.com', 'PST Home Decor');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Password Reset OTP";
            $mail->Body = "Hello,<br><br>Your OTP for password reset is: <b>$otp</b><br>It is valid for 10 minutes.<br><br>Thanks,<br>PST Home Decor";

            $mail->send();

            $msg = "<p style='color:green;'>✅ OTP sent to your email!</p>";
            header("Location: verify_otp.php");
            exit();
        } catch (Exception $e) {
            $msg = "<p style='color:red;'>❌ Message could not be sent. Error: {$mail->ErrorInfo}</p>";
        }
    } else {
        $msg = "<p style='color:red;'>❌ Email not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password</title>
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
        <h2>Forgot Password</h2>
        <?php echo $msg; ?>
        <form method="post">
            <input type="email" name="email" placeholder="Enter your Email" required>
            <button type="submit" name="send_otp">Send OTP</button>
        </form>
    </div>
</body>

</html>