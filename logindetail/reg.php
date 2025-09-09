<?php
include('../admin/conection.php');

// include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    // ✅ Check confirm password
    if ($password !== $cpassword) {
        echo "<script>alert('❌ Passwords do not match!');</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // ✅ Handle file upload
        $user_image = "";
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $user_image = time() . "_" . basename($_FILES['image']['name']);
            $temp_name = $_FILES['image']['tmp_name'];

            // ✅ upload folder path (htdocs/p1/img/user_img/)
            $upload_dir = __DIR__ . "/../img/user_img/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($temp_name, $upload_dir . $user_image)) {
                // success
            } else {
                $user_image = ""; // fallback
            }
        }
        // ✅ Insert query
        $query = "INSERT INTO usertbl 
            (username, user_email, user_password, user_image, user_address, user_mobile) 
            VALUES 
            ('$username', '$email', '$hashed_password', '$user_image', '$address', '$mobile')";

        if (mysqli_query($conn, $query)) {
            // ✅ Send Email
            $mail = new PHPMailer(true);
            try {
                // SMTP settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'psthomedecor@gmail.com'; // 🔹 your Gmail
                $mail->Password = 'jfwzcltywssaoiqt';   // 🔹 your 16-char App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Sender & Recipient
                $mail->setFrom('psthomedecor@gmail.com', 'PST HomeDecore');
                $mail->addAddress($email, $username);

                // Email Content
                $mail->isHTML(true);
                $mail->Subject = "🎉 Welcome $username - Registration Successful";

                $mail->Body = "
                    <div style='font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;'>
                        <div style='max-width:600px; margin:auto; background:#fff; border-radius:10px; padding:20px; box-shadow:0 4px 10px rgba(0,0,0,0.1);'>
                            <h2 style='color:#ff6f61; text-align:center;'>🎉 Welcome to PST HomeDecore 🎉</h2>
                            <p style='font-size:16px; color:#333;'>Hello <b>$username</b>,</p>
                            <p style='font-size:15px; color:#555;'>✅ Your registration was successful!</p>

                            <div style='background:#f9f9f9; border-left:5px solid #ff6f61; padding:15px; margin:20px 0;'>
                                <h3 style='margin:0; color:#444;'>🔑 Your Login Details:</h3>
                                <p><b>👤 Username:</b> $username</p>
                                <p><b>🔒 Password:</b> $password</p>
                            </div>

                            <p style='font-size:14px; color:#555;'>You can now login and start exploring our services.</p>

                            <div style='text-align:center; margin:25px 0;'>
                                <a href='http://localhost/p1/logindetail/log.php' 
                                   style='background:#ff6f61; color:#fff; text-decoration:none; padding:12px 25px; border-radius:30px; font-size:15px; font-weight:bold;'>Login Now</a>
                            </div>

                            <p style='font-size:13px; color:#777; text-align:center;'>If you did not register, please ignore this email.</p>
                        </div>
                    </div>
                ";

                $mail->send();
                echo "<script>alert('✅ Registration successful! Confirmation email sent.'); window.location='log.php';</script>";
            } catch (Exception $e) {
                echo "<script>alert('✅ Registration saved but email failed: {$mail->ErrorInfo}'); window.location='log.php';</script>";
            }
        } else {
            echo "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('123.jpg') no-repeat center center/cover;
            padding: 30px;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 20px;
            width: 900px;
            /* increased width */
            max-width: 100%;
            color: #fff;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.35);
        }

        .register-container h1 {
            font-size: 32px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 8px;
        }

        .register-container p {
            font-size: 15px;
            text-align: center;
            font-weight: 300;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 25px;
        }

        .input-box {
            position: relative;
            width: 100%;
        }

        .input-box input,
        .input-box textarea {
            width: 100%;
            padding: 14px 45px;
            border-radius: 35px;
            border: none;
            outline: none;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            transition: 0.3s;
        }

        .input-box textarea {
            height: 100px;
            border-radius: 20px;
            padding: 14px 20px 14px 45px;
        }

        .input-box input[type="file"] {
            padding: 12px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.15);
            color: #ddd;
        }

        .input-box input::placeholder,
        .input-box textarea::placeholder {
            color: #eee;
            font-weight: 300;
        }

        .input-box input:focus,
        .input-box textarea:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.4);
        }

        .input-box i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #ddd;
            font-size: 16px;
        }

        .register-container .btn {
            grid-column: span 2;
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            border: none;
            border-radius: 35px;
            background: linear-gradient(135deg, #ff9f80, #ff6f61);
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            color: #fff;
            transition: all 0.3s ease-in-out;
        }

        .register-container .btn:hover {
            background: linear-gradient(135deg, #ff6f61, #ff9f80);
            transform: scale(1.03);
        }

        .register-container a {
            grid-column: span 2;
            text-align: center;
            display: block;
            margin-top: 15px;
            font-size: 14px;
            color: #fff;
            text-decoration: none;
            opacity: 0.9;
        }

        .register-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h1>Create Account</h1>
        <p>Join us today! Fill out the form below.</p>

        <form class="form-grid" method="POST" enctype="multipart/form-data">
            <div class="input-box">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-box">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="input-box">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="input-box">
                <i class="fa fa-lock"></i>
                <input type="password" name="cpassword" placeholder="Confirm Password" required>
            </div>

            <div class="input-box">
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="input-box">
                <i class="fa fa-phone"></i>
                <input type="tel" name="mobile" placeholder="Mobile Number" required>
            </div>

            <div class="input-box" style="grid-column: span 2;">
                <i class="fa fa-home"></i>
                <textarea name="address" placeholder="Address"></textarea>
            </div>

            <button class="btn" type="submit">Register</button>
            <a href="log.php">Already have an account? Login</a>
        </form>
    </div>
</body>

</html>