<?php
session_start();
include_once("admin/conection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: logindetail/log.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$sql = "SELECT * FROM usertbl WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | PST</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* User Profile Page fix for header overlap */
        .up-page {
            background: #f7f7f7;
        }


        /* Profile Container */
        .up-container {
            max-width: 950px;
            margin: 100px auto;
            background: #fff;
            margin: 150px auto 50px;
            /* 👈 margin-top vadhari devu */
            position: relative;
            z-index: 1;
            /* ensure it comes below header properly */
            border-radius: 20px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.15);
            padding: 40px;
            animation: upFadeIn 1s ease;
        }

        /* Fade In Animation */
        @keyframes upFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Section */
        .up-header {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .up-header img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #98580b;
            transition: transform 0.3s ease;
        }

        .up-header img:hover {
            transform: scale(1.1) rotate(4deg);
        }

        .up-header h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
            color: #98580b;
        }

        .up-header p {
            margin: 6px 0 0;
            font-size: 15px;
            color: #666;
        }

        /* Details Grid */
        .up-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 25px;
        }

        .up-card {
            background: #f9f4ef;
            padding: 20px;
            border-radius: 15px;
            transition: all 0.3s ease;
            border-left: 5px solid transparent;
        }

        .up-card:hover {
            transform: translateY(-5px);
            border-left: 5px solid #98580b;
            box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.1);
        }

        .up-card i {
            font-size: 20px;
            color: #98580b;
            margin-right: 8px;
        }

        .up-card h4 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .up-card p {
            margin: 0;
            font-size: 14px;
            color: #444;
        }

        /* Actions */
        .up-actions {
            margin-top: 30px;
            text-align: center;
        }

        .up-actions a {
            display: inline-block;
            margin: 10px;
            padding: 12px 28px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .up-edit-btn {
            background: #98580b;
            color: #fff;
        }

        .up-edit-btn:hover {
            background: #7a3e1d;
            transform: translateY(-2px);
        }

        /* Logout Button */
        .up-logout-btn {
            background: #333;
            color: #fff;
        }

        .up-logout-btn:hover {
            background: #000;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .up-header {
                flex-direction: column;
                text-align: center;
            }

            .up-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="up-page">

    <div class="up-container">
        <!-- Profile Header -->
        <div class="up-header">
            <img src="img/user_img/<?php echo htmlspecialchars($user['user_image']); ?>" alt="User Profile">
            <div>
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                <p><i class="fa-solid fa-id-badge"></i> User ID: #<?php echo htmlspecialchars($user['user_id']); ?></p>
            </div>
        </div>

        <!-- Profile Details -->
        <div class="up-details">
            <div class="up-card">
                <h4><i class="fa-solid fa-envelope"></i> Email</h4>
                <p><?php echo htmlspecialchars($user['user_email']); ?></p>
            </div>
            <div class="up-card">
                <h4><i class="fa-solid fa-phone"></i> Mobile</h4>
                <p><?php echo htmlspecialchars($user['user_mobile']); ?></p>
            </div>
            <div class="up-card">
                <h4><i class="fa-solid fa-location-dot"></i> Address</h4>
                <p><?php echo htmlspecialchars($user['user_address']); ?></p>
            </div>
            <div class="up-card">
                <h4><i class="fa-solid fa-lock"></i> Password</h4>
                <p>********</p>
            </div>
        </div>

        <!-- Profile Actions -->
        <div class="up-actions">
            <a href="edit_profile.php" class="up-edit-btn">Edit Profile</a>
            <a href="logout.php" class="up-logout-btn">Logout</a>
        </div>
    </div>

</body>

</html>