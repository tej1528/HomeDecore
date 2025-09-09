<?php
session_start();
include_once("admin/conection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: logindetail/log.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current user info
$sql = "SELECT * FROM usertbl WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle update form
if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['user_email'];
    $mobile = $_POST['user_mobile'];
    $address = $_POST['user_address'];
    $image = $user['user_image']; // old image by default

    // Handle new image upload
    if (!empty($_FILES['user_image']['name'])) {
        $targetDir = "img/user_img/";
        $fileName = time() . "_" . basename($_FILES['user_image']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['user_image']['tmp_name'], $targetFile)) {
            $image = $fileName;
        }
    }

    // Update query
    $update = "UPDATE usertbl SET username=?, user_email=?, user_mobile=?, user_address=?, user_image=? WHERE user_id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("sssssi", $username, $email, $mobile, $address, $image, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully'); window.location='userprofile.php';</script>";
    } else {
        echo "<script>alert('Error updating profile');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profile | PST</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .up-container {
            max-width: 950px;
            margin: 150px auto 50px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.15);
            padding: 40px;
            animation: upFadeIn 1s ease;
        }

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

        /* Header */
        .up-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .up-header img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 4px solid #98580b;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .up-header img:hover {
            transform: scale(1.1) rotate(4deg);
        }

        .up-header h2 {
            margin: 15px 0 5px;
            font-size: 28px;
            font-weight: 700;
            color: #98580b;
        }

        /* Form */
        .up-form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        .up-form input,
        .up-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            transition: border 0.3s ease;
        }

        .up-form input:focus,
        .up-form textarea:focus {
            border-color: #98580b;
            outline: none;
        }

        /* Actions */
        .up-actions {
            text-align: center;
            margin-top: 20px;
        }

        .up-actions button,
        .up-actions a {
            display: inline-block;
            margin: 10px;
            padding: 12px 28px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .up-save-btn {
            background: #98580b;
            color: #fff;
            border: none;
        }

        .up-save-btn:hover {
            background: #7a3e1d;
            transform: translateY(-2px);
        }

        .up-cancel-btn {
            background: #ccc;
            color: #333;
        }

        .up-cancel-btn:hover {
            background: #999;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <div class="up-container">
        <div class="up-header">
            <img src="img/user_img/<?php echo htmlspecialchars($user['user_image']); ?>" alt="Profile">
            <h2>Edit Profile</h2>
        </div>

        <form method="POST" enctype="multipart/form-data" class="up-form">
            <label>Profile Picture</label>
            <input type="file" name="user_image">

            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label>Email</label>
            <input type="email" name="user_email" value="<?php echo htmlspecialchars($user['user_email']); ?>" required>

            <label>Mobile</label>
            <input type="text" name="user_mobile" value="<?php echo htmlspecialchars($user['user_mobile']); ?>"
                required>

            <label>Address</label>
            <textarea name="user_address" rows="3"
                required><?php echo htmlspecialchars($user['user_address']); ?></textarea>

            <div class="up-actions">
                <button type="submit" name="update" class="up-save-btn">Save Changes</button>
                <a href="userprofile.php" class="up-cancel-btn">Cancel</a>
            </div>
        </form>
    </div>

</body>

</html>