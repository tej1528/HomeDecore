<?php
include('conection.php');
include_once "adminindex.php";

// ===== DELETE USER =====
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM `usertbl` WHERE user_id=$user_id");
    echo "<script>alert('🗑 User deleted successfully!'); window.location.href='manageusers.php';</script>";
}

// ===== BAN USER =====
if (isset($_GET['ban'])) {
    $user_id = intval($_GET['ban']);
    mysqli_query($conn, "UPDATE `usertbl` SET user_status='banned' WHERE user_id=$user_id");
    echo "<script>alert('🚫 User banned successfully!'); window.location.href='manageuser.php';</script>";
}

// ===== UNBAN USER =====
if (isset($_GET['unban'])) {
    $user_id = intval($_GET['unban']);
    mysqli_query($conn, "UPDATE `usertbl` SET user_status='active' WHERE user_id=$user_id");
    echo "<script>alert('✅ User unbanned successfully!'); window.location.href='manageuser.php';</script>";
}

// ===== FETCH USERS =====
$users = mysqli_query($conn, "SELECT * FROM `usertbl` ORDER BY user_id DESC");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <style>
        body {
            background: #fdf6f0;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }

        .manage-users-card {
            width: 99%;
            margin-left: 130px;
        }

        @media (max-width: 768px) {
            .manage-users-card {
                margin-left: 0;
                /* reset on small screens */
            }
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        h2,
        h4 {
            color: #4b6cb7;
            font-weight: 700;
        }

        .table-responsive {
            overflow: hidden;
            border-radius: 15px;
        }

        .table {
            border-radius: 12px;
            margin-top: 20px;
            background: #fff;
            transition: all 0.3s ease;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: rgba(118, 75, 162, 0.1);
            transform: translateX(5px);
            transition: all 0.3s ease;
        }

        .btn-custom {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-edit {
            background: #ffb74d;
            color: #fff;
            border: none;
        }

        .btn-edit:hover {
            background: #ffa726;
        }

        .btn-delete {
            background: #e57373;
            color: #fff;
            border: none;
        }

        .btn-delete:hover {
            background: #f44336;
        }

        img.user-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #764ba2;
            transition: transform 0.3s ease;
        }

        img.user-img:hover {
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .table-responsive {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="card p-4 shadow-lg manage-users-card">
            <h2 class="text-center mb-4"><i class="las la-users"></i> Manage Users</h2>


            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Image</th>
                            <th>Address</th>
                            <th>Mobile</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($users)) { ?>
                            <tr>
                                <td><?= $row['user_id']; ?></td>
                                <td><?= htmlspecialchars($row['username']); ?></td>
                                <td><?= htmlspecialchars($row['user_email']); ?></td>
                                <td>
                                    <img src="<?= !empty($row['user_image']) ? '../img/user_img/' . $row['user_image'] : '../img/user_img/default.png'; ?>"
                                        class="user-img" alt="User Image">
                                </td>
                                <td><?= htmlspecialchars($row['user_address']); ?></td>
                                <td><?= htmlspecialchars($row['user_mobile']); ?></td>

                                <td>
                                    <?php if ($row['user_status'] === 'banned') { ?>
                                        <a href="?unban=<?= $row['user_id']; ?>" class="btn btn-success btn-sm btn-custom">✅
                                            Unban</a>
                                    <?php } else { ?>
                                        <a href="?ban=<?= $row['user_id']; ?>" class="btn btn-warning btn-sm btn-custom">🚫
                                            Ban</a>
                                    <?php } ?>
                                    <a href="?delete=<?= $row['user_id']; ?>" onclick="return confirm('Are you sure?')"
                                        class="btn btn-delete btn-sm btn-custom">🗑 Delete</a>
                                </td>



                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>