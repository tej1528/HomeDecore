<?php
// Start session

session_start();
include_once("admin/conection.php");
include_once("function.php"); // 👈 very important


// Handle logout
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Default null
$userData = null;

// Check if user logged in
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $sql = "SELECT * FROM usertbl WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $userData = $result->fetch_assoc();
    }
}
?>



<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>PST Header</title>

<!-- ZMDI Icons -->
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/material-design-iconic-font@2.2.0/dist/css/material-design-iconic-font.min.css" />

<style>
    body {
        margin: 0;
        padding-top: 60px;
        /* 10px extra space below header */
    }

    header {
        width: 100%;
        padding: 0px 40px;
        height: 110px;
        background-color: #f3e7d9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: fixed;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid #ddd;
        overflow: visible;
    }

    .logo img {
        height: 110px;
        margin-top: -5px;
        transform: translateY(5px);
    }

    nav ul {
        display: flex;
        list-style: none;
        gap: 40px;
    }

    nav ul li {
        position: relative;
    }

    nav ul li a {
        text-decoration: none;
        color: #333;
        font-size: 16px;
        text-transform: uppercase;
        font-weight: 600;
        padding: 8px 0;
        transition: color 0.2s;
        margin-left: 4px;

        /* spacing from text */
        vertical-align: middle;

        transition: transform 0.3s;
    }

    nav ul li:hover>a i {
        transform: rotate(180deg);
    }

    nav ul li a:hover {
        color: #000000ff;
    }

    /* Submenu */
    .sub-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: #f3e7d9;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 0;
        min-width: 220px;
        z-index: 1000;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
        animation: fadeIn 0.3s ease-in-out;
    }

    nav ul li:hover .sub-menu {
        display: block;
    }

    .sub-menu ul {
        display: block;
        margin: 0;
        padding: 0;
    }

    .sub-menu ul li {
        padding: 10px 20px;
        transition: all 0.3s ease-in-out;
        border-radius: 6px;
    }

    .sub-menu ul li a {
        font-size: 14px;
        color: #000;
        font-weight: 500;
        display: block;

    }

    .sub-menu ul li:hover {
        background: #98580b;
        transform: translateX(5px);
        color: #ffffffff;
    }


    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .search-form {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 40px;
        overflow: hidden;
        backdrop-filter: blur(6px);
        border: 1px solid rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease-in-out;
    }

    .search-form input[type="search"] {
        padding: 10px 18px;
        font-size: 14px;
        border: none;
        outline: none;
        background: transparent;
        color: #333;
        width: 160px;
        transition: width 0.4s ease-in-out;
    }

    .search-form input[type="search"]::placeholder {
        color: rgba(0, 0, 0, 0.5);
        font-style: italic;
    }

    .search-form input[type="search"]:focus {
        width: 220px;
        /* expands on focus */
    }

    .search-form input[type="submit"] {
        padding: 10px 20px;
        font-size: 14px;
        background: linear-gradient(45deg, #98580b, #c07a2a);
        color: #fff;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease-in-out;
        border-radius: 40px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
    }

    .search-form input[type="submit"]:hover {
        background: linear-gradient(45deg, #7a3e1d, #a0522d);
        transform: scale(1.1);
    }


    .search-form input[type="submit"] {
        padding: 6px 12px;
        font-size: 14px;
        background: #333;
        color: #fff;
        border: none;
        height: 34px;
        border-radius: 0 3px 3px 0;
        cursor: pointer;
    }

    .cart-icon {
        position: relative;
    }

    .cart-icon .cart-count {
        position: absolute;
        top: 35px;
        right: -12px;
        background: red;
        color: white;
        font-size: 12px;
        font-weight: bold;
        border-radius: 50%;
        padding: 2px 6px;
    }

    .cart-icon span {
        position: absolute;
        top: -8px;
        right: -12px;
        background-color: red;
        color: white;
        font-size: 12px;
        padding: 2px 6px;
        border-radius: 50%;
    }

    /* User profile */
    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #333;
        font-weight: 600;
    }

    .user-profile img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #98580b;
    }

    /* User menu wrapper */
    .user-menu {
        position: relative;
        display: inline-block;
    }

    /* Dropdown */
    .user-dropdown {
        display: none;
        position: absolute;
        top: 50px;
        right: 0;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        min-width: 180px;
        box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.1);
        z-index: 9999;
    }

    .user-dropdown a,
    .user-dropdown button {
        display: block;
        padding: 10px 15px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
        font-weight: 500;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
    }

    .user-dropdown a:hover,
    .user-dropdown button:hover {
        background: #98580b;
        color: #fff;
    }

    /* Show dropdown on hover */
    .user-menu:hover .user-dropdown {
        display: block;
    }


    .logout-btn {
        background: #a0522d;
        color: #fff;
        border: none;
        padding: 5px 12px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 14px;
    }

    .logout-btn:hover {
        background: #7a3e1d;
    }
</style>

<header>
    <!-- Logo -->
    <div class="logo">
        <a href="index.php">
            <img src="img/logo/pstlog2.png" alt="Logo">
        </a>
    </div>

    <!-- Main Menu -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li>
                <a href="iproduct.php">Products <i class="zmdi zmdi-chevron-down" style="font-size:12px;"></i></a>
                <div class="sub-menu">
                    <ul>
                        <li><a href="fountain.php">Fountain</a></li>
                        <li><a href="mirror.php">Mirror</a></li>
                        <li><a href="wallshelves.php">Wallshelves</a></li>
                        <li><a href="wallart.php">Wall Art</a></li>
                        <li><a href="clock.php">Clock</a></li>
                        <li><a href="showpiece.php">Showpiece</a></li>
                        <li><a href="light.php">Light</a></li>
                        <li><a href="photoframe.php">Photoframe</a></li>
                    </ul>
                </div>
            </li>

            <li><a href="Contact_us.php">Contact</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </nav>

    <!-- Search & Cart & Profile -->
    <div class="header-right">
        <form class="search-form" action="search_product.php" method="get">
            <input type="search" name="search_data" placeholder="Search">
            <input type="submit" value="Search" name="search_data_product">
        </form>

        <!-- Cart Icon -->
        <!-- Cart Icon -->
        <li class="cart-icon">
            <a href="cart.php">
                <i class="zmdi zmdi-shopping-cart"></i>
                <span class="cart-count"><?php echo cart_item(); ?></span>
            </a>
        </li>

        <!-- User Profile -->
        <?php if (!empty($userData)): ?>
            <div class="user-menu">
                <a href="javascript:void(0);" class="user-profile">
                    <img src="img/user_img/<?php echo htmlspecialchars($userData['user_image']); ?>" alt="User">
                    <span><?php echo htmlspecialchars($userData['username']); ?></span>
                </a>

                <!-- Dropdown Menu -->
                <div class="user-dropdown">
                    <a href="userprofile.php"><i class="zmdi zmdi-account"></i> Manage Profile</a>
                    <a href="orders.php"><i class="zmdi zmdi-receipt"></i> My Orders</a>

                    <a href="change_password.php"><i class="zmdi zmdi-lock"></i> Change Password</a>
                    <a href="order_tracking.php"><i class="zmdi zmdi-truck"></i> Track My Order</a>
                    <form method="post" style="margin:0;">
                        <button type="submit" name="logout" class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <a href="logindetail/log.php" class="user-profile">
                <img src="img/default-user.png" alt="User">
                <span>Guest</span>
            </a>
        <?php endif; ?>

    </div>
</header>