<?php
include('conection.php');
session_start();

// Prevent direct entry without login
if (!isset($_SESSION['admin_name'])) {
    header("location:admin_login.php");
    exit();
}

// Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("location:admin_login.php");

    exit();
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Modern Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <style>
        /* ===== Reset ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #fdf6f0;
            color: #333;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 250px;
            position: fixed;
            height: 100%;
            background: linear-gradient(180deg, #4f9178ff, #ffd3b6);
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .sidebar .side-header h3 {
            text-align: center;
            padding: 20px 0;
            font-size: 26px;
            color: #2e7d32;
            font-weight: 600;
        }

        .profile {
            text-align: center;
            padding: 15px 0;
        }

        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto;
            background-size: cover;
            background-position: center;
            border: 3px solid #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .profile h4 {
            margin-top: 10px;
            font-size: 18px;
            color: #4a148c;
            font-weight: 500;
        }

        .side-menu ul {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .side-menu ul li a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            text-decoration: none;
            color: #000000ff;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .side-menu ul li a:hover,
        .side-menu ul li a.active {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        /* ===== Main Content ===== */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        /* ===== Header ===== */
        header {
            background: linear-gradient(180deg, #9dd7c1ff, #ebe1dbff);
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            color: #000000ff;
        }

        header .header-content label {
            font-size: 24px;
            color: #000000ff;
            cursor: pointer;
            margin-right: 20px;
        }

        header .header-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        header .header-menu .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        header .header-menu .user .bg-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-size: cover;
            background-position: center;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        header .header-menu form button {
            padding: 6px 14px;
            border-radius: 20px;
            border: none;
            background: #a8e6cf;
            font-weight: 600;
            transition: 0.3s;
        }

        header .header-menu form button:hover {
            background: #4a148c;
            color: #fff;
        }

        /* ===== Cards ===== */
        .analytics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            grid-gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
        }

        .card-head h2,
        .card-head h3 {
            font-size: 28px;
            font-weight: bold;
            color: #2e7d32;
        }

        .card-head span {
            font-size: 34px;
            color: #ff7043;
            position: absolute;
            top: 15px;
            right: 15px;
        }

        .card-progress small {
            display: block;
            margin: 10px 0;
            color: #555;
        }

        .dashboard-button {
            background: linear-gradient(135deg, #a8e6cf, #ffd3b6);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dashboard-button:hover {
            background: linear-gradient(135deg, #e1bee7, #f8bbd0);
            transform: scale(1.05);
        }

        .dashboard-button a {
            text-decoration: none;
            color: #4a148c;
            font-weight: bold;
        }

        /* ===== Animation ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeInUp 0.8s ease both;
        }
    </style>

    <script>
        // Show current time
        setInterval(function () {
            var currentTime = new Date();
            document.getElementById('currentTime').innerHTML =
                'Current Time: ' + currentTime.toLocaleTimeString();
        }, 1000);
    </script>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="side-header">
            <h3>M<span>odern</span></h3>
        </div>

        <div class="side-content">
            <div class="profile">
                <div class="profile-img bg-img" style="background-image: url('../img/user2.jpg')"></div>
                <h4><?php echo $_SESSION['admin_name']; ?></h4>
            </div>

            <div class="side-menu">
                <ul>
                    <li><a href="adminindex.php" class="active"><span
                                class="las la-home"></span><small>Dashboard</small></a></li>

                    <li><a href="insert_product.php"><span class="las la-chart-bar"></span><small>Insert
                                Product</small></a></li>

                    <li><a href="insert_categories.php"><span class="las la-chart-bar"></span><small>Insert
                                Category</small></a></li>
                    <li><a href="viewdelete.php"><span class="las la-clipboard-list"></span><small>Delete
                                Product</small></a></li>
                    <li><a href="viewupdate.php"><span class="las la-clipboard-list"></span><small>Update
                                Product</small></a></li>
                    <li><a href="OnlinePayment.php"><span class="las la-clipboard-list"></span><small>Online
                                Payment List</small></a></li>
                    <li><a href="Contact.php"><span class="las la-clipboard-list"></span><small>Customer
                                Message</small></a></li>
                    <li><a href="admin_show.php"><span class="las la-tasks"></span><small>Admin</small></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <header>
            <div class="header-content">
                <label for="menu-toggle"><span class="las la-bars"></span></label>
            </div>
            <div class="header-menu">
                <span style="font-weight:500; font-size:16px;">Welcome, <?php echo $_SESSION['admin_name']; ?></span>
                <div class="user">
                    <div class="bg-img" style="background-image: url('../img/user2.jpg')"></div>
                    <form method="post">
                        <button name="logout">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <main>
            <div class="page-header">
                <h1>Dashboard</h1>
                <small>Home / Dashboard</small>
            </div>

            <div class="page-content">
                <p id="currentTime"></p>
                <div class="analytics">
                    <!-- Users -->
                    <div class="card">
                        <div class="card-head">
                            <h2>
                                <?php
                                $countQuery = "SELECT COUNT(*) AS totalUsers FROM usertbl";
                                $countResult = mysqli_query($conn, $countQuery);
                                $countRow = mysqli_fetch_assoc($countResult);
                                echo $countRow['totalUsers'];
                                ?>
                            </h2>
                            <span class="las la-user-friends"></span>
                        </div>
                        <div class="card-progress">
                            <small>All login Users activity</small>
                            <button class="dashboard-button"><a href="manageuser.php">User</a></button>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="card">
                        <div class="card-head">
                            <h2>
                                <?php
                                $countQuery = "SELECT COUNT(*) AS totalUsers FROM categories";
                                $countResult = mysqli_query($conn, $countQuery);
                                $countRow = mysqli_fetch_assoc($countResult);
                                echo $countRow['totalUsers'];
                                ?>
                            </h2>
                            <span class="las la-eye"></span>
                        </div>
                        <div class="card-progress">
                            <small>View all categories</small>
                            <button class="dashboard-button"><a href="insert_categories.php">Category</a></button>
                        </div>
                    </div>

                    <!-- Products -->
                    <div class="card">
                        <div class="card-head">
                            <h2>
                                <?php
                                $countQuery = "SELECT COUNT(*) AS totalUsers FROM products";
                                $countResult = mysqli_query($conn, $countQuery);
                                $countRow = mysqli_fetch_assoc($countResult);
                                echo $countRow['totalUsers'];
                                ?>
                            </h2>
                            <span class="las la-box"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total product growth</small>
                            <button class="dashboard-button"><a href="insert_product.php">Product</a></button>
                        </div>
                    </div>

                    <!-- Orders -->
                    <div class="card">
                        <div class="card-head">
                            <h3>
                                <?php
                                $countQuery = "SELECT COUNT(*) AS totalUsers FROM orders";
                                $countResult = mysqli_query($conn, $countQuery);
                                $countRow = mysqli_fetch_assoc($countResult);
                                echo $countRow['totalUsers'];
                                ?>
                            </h3>
                            <span class="las la-shopping-cart"></span>
                        </div>
                        <div class="card-progress">
                            <small>All users data</small>
                            <button class="dashboard-button"><a href="adminindex.php?order_list">COD Payment
                                    List</a></button>
                        </div>
                    </div>
                </div>



            </div>
        </main>
    </div>
</body>

</html>