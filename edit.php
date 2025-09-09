<?php
// Start session
session_start();
include_once("admin/conection.php"); // DB connection

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: logindetail/log.php");
    exit();
}

$uid = $_SESSION['user_id'];
$userData = null;

// Fetch user data
$sql = "SELECT * FROM usertbl WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $userData = $result->fetch_assoc();
}

// Handle profile update
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    $update = $conn->prepare("UPDATE usertbl 
        SET username=?, user_email=?, user_mobile=?, user_address=? 
        WHERE user_id=?");
    $update->bind_param("ssssi", $name, $email, $mobile, $address, $uid);

    if ($update->execute()) {
        echo "<script>alert('Profile Updated Successfully!');</script>";
        echo "<script>window.location.href='userprofile.php';</script>";
    } else {
        echo "<script>alert('Something went wrong.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f9f6f1;
        }

        .profile-card {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
        }

        .profile-card h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #6b4226;
        }

        .btn-custom {
            background: #6b4226;
            color: #fff;
            border-radius: 30px;
        }

        .btn-custom:hover {
            background: #8c5b39;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="profile-card">
            <h3>Edit Profile</h3>
            <form method="post">
                <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($userData['username'] ?? '') ?>"
                        class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($userData['user_email'] ?? '') ?>"
                        class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Mobile</label>
                    <input type="text" name="mobile" value="<?= htmlspecialchars($userData['user_mobile'] ?? '') ?>"
                        class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Address</label>
                    <textarea name="address"
                        class="form-control"><?= htmlspecialchars($userData['user_address'] ?? '') ?></textarea>
                </div>
                <button type="submit" name="update" class="btn btn-custom w-100">Update Profile</button>
            </form>
        </div>
    </div>
</body>

</html>