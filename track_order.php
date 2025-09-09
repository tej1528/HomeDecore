<?php
session_start();
include_once("admin/conection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: logindetail/log.php");
    exit();
}

if (!isset($_GET['invoice'])) {
    echo "Invalid request!";
    exit();
}

$invoice = $_GET['invoice'];
$user_id = $_SESSION['user_id'];

// Fetch order
$sql = "SELECT * FROM orders WHERE invoice_no=? AND user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $invoice, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "Order not found!";
    exit();
}

// Fetch items
$item_sql = "SELECT * FROM order_items WHERE order_id=?";
$item_stmt = $conn->prepare($item_sql);
$item_stmt->bind_param("i", $order['id']);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- animate css -->
    <link rel="stylesheet" href="css/animate.min.css">
    <!-- jquery-ui.min css -->
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <!-- meanmenu css -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- nivo-slider css -->
    <link rel="stylesheet" href="lib/css/nivo-slider.css">
    <link rel="stylesheet" href="lib/css/preview.css">
    <!-- slick css -->
    <link rel="stylesheet" href="css/slick.min.css">
    <!-- lightbox css -->
    <link rel="stylesheet" href="css/lightbox.min.css">
    <!-- material-design-iconic-font css -->
    <link rel="stylesheet" href="css/material-design-iconic-font.css">
    <!-- All common css of theme -->
    <link rel="stylesheet" href="css/default.css">
    <!-- style css -->
    <link rel="stylesheet" href="style.min.css">
    <!-- shortcode css -->
    <link rel="stylesheet" href="css/shortcode.css">
    <!-- responsive css -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- modernizr css -->
    <script src="js/vendor/modernizr-3.11.2.min.js"></script>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #ffffffff;
            color: #000000ff;
        }

        .track-container {
            width: 90%;
            margin: 60px auto;
            display: flex;
            gap: 60px;
        }

        .left,
        .right {
            flex: 1;
        }

        /* Left: Product */
        .left h3 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 18px;
            font-weight: 500;
        }

        .product-box {
            text-align: center;
        }

        .product-box img {
            width: 250px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .product-box h4 {
            margin: 10px 0;
            font-size: 18px;
            font-weight: 600;
        }

        .product-box p {
            font-size: 14px;
            color: #000000ff;
            margin: 5px 0;
        }

        .product-box .price {
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #f1c40f;
        }

        /* Right: Order Details */
        .right h3 {
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 600;
        }

        .info p {
            margin: 8px 0;
            font-size: 15px;
            color: #000000ff;
        }

        .info strong {
            color: #f1c40f;
        }

        .btn-row {
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-right: 12px;
            cursor: pointer;
            border: none;
        }

        .invoice-btn {
            background: #c09055;
            color: #000;
        }

        .cancel-btn {
            background: #222;
            color: #fff;
            border: 1px solid #e74c3c;
        }

        .invoice-btn:hover {
            background: #a6783a;
        }

        .cancel-btn:hover {
            background: #e74c3c;
        }

        .status-msg {
            margin-top: 20px;
            font-size: 14px;
            color: #e74c3c;
            font-weight: 500;
            display: inline-block;
        }

        .eta {
            margin-top: 15px;
            font-size: 14px;
            color: #fff;
            background: #111;
            padding: 12px;
            border-radius: 8px;
            display: inline-block;
        }

        .order-banner {
            background: url('img/banner.jpg') no-repeat center center/cover;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
        }

        .order-banner h1 {
            font-size: 40px;
            font-weight: bold;
            margin: 0;
        }

        .order-banner p {
            margin-top: 10px;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <!--navbar-->
    <!-- HEADER-AREA START -->
    <?php include_once("h1.php"); ?>

    <!-- Banner Section -->
    <div class="order-banner" style="
    background: url('img/bg2.jpg') no-repeat center center/cover;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-align: center;
">
        <div>
            <h1 style="font-size: 40px; font-weight: bold;">ORDER ONLINE</h1>
            <p style="margin-top: 10px;">HOME / SHOP</p>
        </div>
    </div>

    <div class="track-container">
        <!-- Left: Product(s) -->
        <div class="left">
            <h3>Your orders delicious hot food!</h3>
            <?php while ($item = $items->fetch_assoc()): ?>
                <div class="product-box">
                    <?php
                    // check karo product_image column empty to nai
                    $imagePath = !empty($item['product_image']) ? "img/" . $item['product_image'] : "img/no-image.png";
                    ?>
                    <img src="<?php echo $imagePath; ?>" alt="<?php echo $item['product_name']; ?>"
                        style="width:200px; height:auto; border-radius:10px;">

                    <h4><?php echo $item['product_name']; ?></h4>
                    <p><?php echo !empty($item['description']) ? $item['description'] : "Can come naturally from the coffee or as a result of the processing"; ?>
                    </p>
                    <div class="price">₹<?php echo $item['price']; ?></div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Right: Order Details -->
        <div class="right">
            <h3>Order #<?php echo $order['id']; ?> Details</h3>
            <div class="info">
                <p><strong>Order Date :</strong> <?php echo date("Y-m-d", strtotime($order['created_at'])); ?></p>
                <p><strong>Address :</strong> <?php echo $order['address']; ?></p>
                <p><strong>City :</strong> <?php echo "New Delhi"; ?></p>
                <p><strong>State :</strong> <?php echo "Guera"; ?></p>
                <p><strong>Phone :</strong> +91 <?php echo $order['phone']; ?></p>
                <p><strong>Email :</strong> <?php echo $order['email']; ?></p>
                <p><strong>Total Payment :</strong> <?php echo $order['total_price']; ?>/-</p>
            </div>

            <div class="btn-row">
                <?php if ($order['status'] == "Pending"): ?>
                    <a href="cancel_order.php?id=<?php echo $order['id']; ?>" class="btn cancel-btn">Cancel this order</a>
                <?php endif; ?>
                <a href="users_area/invoice.php?invoice=<?php echo $order['invoice_no']; ?>"
                    class="btn btn-sm btn-success btn-view">View Invoice</a>






                <span class="status-msg">
                    <?php if ($order['status'] == "Pending"): ?>
                        Waiting For Restaurant Confirmation...
                    <?php else: ?>
                        Status: <?php echo $order['status']; ?>
                    <?php endif; ?>
                </span>
            </div>

            <div class="eta">
                🚚 Order within the next <b>30 minutes</b> for fast dispatch.<br>
                Estimated arrival by
                <?php echo date("h:i A", strtotime("+30 minutes", strtotime($order['created_at']))); ?>
            </div>
        </div>
    </div>

    <!-- jquery latest version -->
    <script src="js/vendor/jquery-3.6.0.min.js"></script>
    <script src="js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <!-- bootstrap js -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- jquery.meanmenu js -->
    <script src="js/jquery.meanmenu.js"></script>
    <!-- slick.min js -->
    <script src="js/slick.min.js"></script>
    <!-- jquery.treeview js -->
    <script src="js/jquery.treeview.js"></script>
    <!-- lightbox.min js -->
    <script src="js/lightbox.min.js"></script>
    <!-- jquery-ui js -->
    <script src="js/jquery-ui.min.js"></script>
    <!-- jquery.nivo.slider js -->
    <script src="lib/js/jquery.nivo.slider.js"></script>
    <script src="lib/home.js"></script>
    <!-- jquery.nicescroll.min js -->
    <script src="js/jquery.nicescroll.min.js"></script>
    <!-- countdon.min js -->
    <script src="js/countdon.min.js"></script>
    <!-- wow js -->
    <script src="js/wow.min.js"></script>
    <!-- plugins js -->
    <script src="js/plugins.js"></script>
    <!-- main js -->
    <script src="js/main.min.js"></script>
</body>

</html>