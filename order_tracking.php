<?php
include('./admin/conection.php');
include('function.php');

// ✅ Default variables define karo
$error = "";
$order = null;
$steps = ["Order Placed", "Processing", "Shipped", "Out for Delivery", "Delivered"];
$currentStep = 0;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $tracking_no = mysqli_real_escape_string($conn, $_POST['tracking_no']);

    $sql = "SELECT * FROM orders WHERE tracking_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $tracking_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();

        // ✅ Status to step mapping
        switch (strtolower($order['status'])) {
            case "pending":
                $currentStep = 0;
                break;
            case "processing":
                $currentStep = 1;
                break;
            case "shipped":
                $currentStep = 2;
                break;
            case "out for delivery":
                $currentStep = 3;
                break;
            case "delivered":
                $currentStep = 4;
                break;
            default:
                $currentStep = 0;
        }
    } else {
        $error = "❌ Invalid Tracking Number!";
    }
}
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
        <style><style>body {
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .box {
            max-width: 700px;
            margin: 70px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-weight: bold;
            letter-spacing: 1px;
        }

        form {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }

        form input {
            padding: 12px;
            width: 70%;
            border: 2px solid #007bff;
            border-radius: 30px 0 0 30px;
            outline: none;
            transition: 0.3s;
        }

        form input:focus {
            border-color: #28a745;
            box-shadow: 0 0 8px rgba(40, 167, 69, 0.5);
        }

        form button {
            padding: 12px 25px;
            border: none;
            background: linear-gradient(45deg, #007bff, #00c6ff);
            color: white;
            font-weight: bold;
            border-radius: 0 30px 30px 0;
            cursor: pointer;
            transition: transform 0.3s, background 0.3s;
        }

        form button:hover {
            transform: scale(1.05);
            background: linear-gradient(45deg, #0056b3, #0099cc);
        }

        /* Progress Bar */
        .progress-container {
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
            position: relative;
        }

        .progress-container::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            width: 100%;
            height: 6px;
            background: #ddd;
            z-index: 0;
            border-radius: 3px;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
            width: 20%;
            animation: fadeUp 0.8s ease forwards;
        }

        .circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #ddd;
            margin: auto;
            line-height: 45px;
            color: #fff;
            font-weight: bold;
            font-size: 16px;
            transition: background 0.5s, transform 0.3s;
        }

        .step.active .circle {
            background: #28a745;
            transform: scale(1.2);
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.6);
        }

        .step p {
            margin-top: 10px;
            font-size: 14px;
            color: #444;
            transition: color 0.3s;
        }

        .step.active p {
            color: #28a745;
            font-weight: bold;
        }

        /* Order Details */
        .status-details {
            margin-top: 30px;
            background: #f1f1f1;
            padding: 18px;
            border-radius: 12px;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease;
        }

        .status-details p {
            margin: 6px 0;
            font-size: 15px;
            color: #333;
        }

        .status-details p b {
            color: #007bff;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!--navbar-->
    <!-- HEADER-AREA START -->
    <?php include_once("h1.php"); ?>
    <div class="box">
        <h2>Track My Order</h2>
        <form method="post">
            <input type="text" name="tracking_no" placeholder="Enter Tracking Number" required>
            <button type="submit">Track Order</button>
        </form>

        <?php if ($error)
            echo "<p style='color:red;'>$error</p>"; ?>

        <?php if ($order) { ?>
            <div class="progress-container">
                <?php foreach ($steps as $index => $step) { ?>
                    <div class="step <?= ($index <= $currentStep) ? 'active' : '' ?>">
                        <div class="circle"><?= $index + 1 ?></div>
                        <p><?= $step ?></p>
                    </div>
                <?php } ?>
            </div>

            <div class="status-details">
                <p><b>Invoice:</b> <?= $order['invoice_no'] ?></p>
                <p><b>Name:</b> <?= $order['name'] ?></p>
                <p><b>Email:</b> <?= $order['email'] ?></p>
                <p><b>Total Price:</b> ₹<?= $order['total_price'] ?></p>
                <p><b>Status:</b> <?= $order['status'] ?></p>
                <p><b>Tracking No:</b> <?= $order['tracking_no'] ?></p>
            </div>
        <?php } ?>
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