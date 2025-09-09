<?php
include('../admin/conection.php');
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_name'])) {
    header("Location: ./adminindex.php");
    exit();
}

if (isset($_POST['register'])) {
    $admin_name = trim($_POST['admin_name']);
    $admin_email = trim($_POST['admin_email']);
    $admin_password = trim($_POST['admin_password']);
    $admin_cpassword = trim($_POST['admin_cpassword']);
    $address = trim($_POST['address']);
    $user_mobile = trim($_POST['user_mobile']);

    // Handle image upload
    $admin_image = NULL;
    if (isset($_FILES['admin_image']) && $_FILES['admin_image']['error'] == 0) {
        $image_name = time() . '_' . basename($_FILES['admin_image']['name']);
        $target_dir = "../img/admin/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES['admin_image']['tmp_name'], $target_file)) {
            $admin_image = $image_name;
        }
    }

    // Check if passwords match
    if ($admin_password !== $admin_cpassword) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT * FROM `admin_tables` WHERE admin_email = ?");
        $stmt->bind_param("s", $admin_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            echo "<script>alert('Email already registered');</script>";
        } else {
            // Hash the password
            $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

            // Insert into database
            $insert = $conn->prepare("INSERT INTO `admin_tables` (admin_name, admin_email, admin_password, admin_image, address, user_mobile) VALUES (?, ?, ?, ?, ?, ?)");
            $insert->bind_param("ssssss", $admin_name, $admin_email, $hashed_password, $admin_image, $address, $user_mobile);

            if ($insert->execute()) {
                echo "<script>alert('Registration successful');</script>";
                echo "<script>window.location.href='admin_login.php';</script>";
            } else {
                echo "<script>alert('Registration failed');</script>";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Registration</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>
        body {
            overflow-x: hidden;
        }
    </style>
</head>

<body>

    <section class="bg-light p-3 p-md-4 p-xl-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="text-center mb-4">Admin Registration</h2>
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="form-floating mb-3">
                                    <input type="text" name="admin_name" id="admin_name" class="form-control"
                                        placeholder="Admin Name" required />
                                    <label for="admin_name">Admin Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="email" name="admin_email" id="admin_email" class="form-control"
                                        placeholder="Admin Email" required />
                                    <label for="admin_email">Admin Email</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" name="admin_password" id="admin_password"
                                        class="form-control" placeholder="Password" required />
                                    <label for="admin_password">Password</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" name="admin_cpassword" id="admin_cpassword"
                                        class="form-control" placeholder="Confirm Password" required />
                                    <label for="admin_cpassword">Confirm Password</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="address" id="address" class="form-control"
                                        placeholder="Address" />
                                    <label for="address">Address</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="user_mobile" id="user_mobile" class="form-control"
                                        placeholder="Mobile Number" />
                                    <label for="user_mobile">Mobile Number</label>
                                </div>
                                <div class="mb-3">
                                    <label for="admin_image" class="form-label">Profile Image</label>
                                    <input type="file" name="admin_image" id="admin_image" class="form-control"
                                        accept="image/*" />
                                </div>
                                <div class="d-grid">
                                    <input type="submit" name="register" value="Register" class="btn btn-primary" />
                                </div>
                            </form>
                            <p class="text-center mt-3">Already have an account? <a href="admin_login.php">Login
                                    here</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>

</html>