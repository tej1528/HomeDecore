<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PST Home Decore</title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Top Header -->
    <header class="top-header">
        <!-- Left: Menu Icon -->
        <span class="menu-icon" onclick="openMenu()">&#9776;</span>

        <!-- Center: Logo -->
        <div class="logo">
            <a href="index.php">
                <img src="img/logo/pstlog5.png" alt="PST Home Decore">
            </a>
        </div>

        <!-- Right: Search + Icons -->
        <div class="header-right">
            <div class="search-bar">
                <form action="search.php" method="get">
                    <input type="text" name="q" placeholder="Search">
                    <button type="submit">search</button>
                </form>
            </div>

            <div class="icons">
                <a href="cart.php"><i class="fa fa-shopping-cart"></i><span class="badge">0</span></a>
                <a href="profile.php"><i class="fa fa-user"></i></a>
                <a href="feedback.php"><i class="fa fa-comment"></i></a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <!-- Side Menu -->
    <nav class="side-menu" id="sideMenu">
        <a href="javascript:void(0)" class="closebtn" onclick="closeMenu()">&times;</a>
        <a href="index.php">Home</a>
        <a href="products.php" class="active">Products</a>
        <a href="contact.php">Contact</a>
        <a href="about.php">About Us</a>
        <a href="feedback.php">Feedback</a>
        <a href="cart.php">Cart</a>
    </nav>

    <script>
        function openMenu() {
            document.getElementById("sideMenu").style.width = "250px";
        }
        function closeMenu() {
            document.getElementById("sideMenu").style.width = "0";
        }
    </script>
    <style>
        /* Reset */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Top header */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #eee9e5;
            padding: 30px 30px;
            position: relative;
        }

        /* Logo Center */
        .top-header .logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .top-header .logo img {
            height: 80px;
        }

        /* Logo Center */
        .top-header .logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 10px;
            /* 👈 ये लाइन लोगो को ऊपर ले जाएगी */
        }


        /* Menu icon left */
        .menu-icon {
            font-size: 28px;
            cursor: pointer;
        }

        /* Right section */
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Search */
        .search-bar form {
            display: flex;
        }

        .search-bar input {
            padding: 6px;
            border: 1px solid #ccc;
        }

        .search-bar button {
            padding: 6px 10px;
            border: 1px solid #ccc;
            background: #fff;
            cursor: pointer;
        }

        /* Icons */
        .icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .icons a {
            color: #000;
            font-size: 18px;
            text-decoration: none;
            position: relative;
        }

        .icons .badge {
            position: absolute;
            top: -6px;
            right: -10px;
            background: red;
            color: #fff;
            font-size: 12px;
            padding: 2px 6px;
            border-radius: 50%;
        }

        /* Logout button */
        .logout-btn {
            background: #d63031;
            color: #fff !important;
            padding: 6px 12px;
            border-radius: 3px;
            font-size: 14px;
        }

        /* Side menu */
        .side-menu {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.6);
            /* 60% opaque black */
            overflow-x: hidden;
            transition: 0.3s;
            padding-top: 60px;
            z-index: 1000;
        }

        .side-menu a {
            padding: 12px 25px;
            text-decoration: none;
            font-size: 18px;
            color: #f1f1f1;
            display: block;
            transition: 0.3s;
        }

        .side-menu a.active {
            background: #c19a5b;
            /* golden highlight */
            color: #fff;
        }

        .side-menu a:hover {
            background: #f1c40f;
            color: #111;
        }

        .side-menu .closebtn {
            position: absolute;
            top: 20px;
            right: 25px;
            font-size: 36px;
        }
    </style>