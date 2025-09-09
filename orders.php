<?php
session_start();
include_once("admin/conection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: logindetail/log.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// fetch user orders
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fbfbfbff;
            color: #fff;
        }

        .page-header {
            background: url('img/bg1.jpg') no-repeat center center/cover;
            text-align: center;
            padding: 200px 20px;
            color: #fff;
        }

        .page-header h2 {
            font-size: 40px;
            margin: 0;
        }

        .order-container {
            width: 90%;
            margin: 40px auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: center;
        }

        th {
            background: #855311ff;
            color: #111;
            text-transform: uppercase;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #1c1c1c;
        }

        tr:nth-child(odd) {
            background: #222;
        }

        td img {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
        }

        .track-btn {
            background: #c99a5c;
            color: #111;
            border: none;
            padding: 8px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .track-btn:hover {
            background: #b88947;
        }

        .order-empty {
            text-align: center;
            padding: 50px;
            font-size: 18px;
        }
    </style>
</head>

<body>

    <!-- Page Header -->
    <div class="page-header">
        <h2>My Orders</h2>
        <p>Home / My Orders</p>
    </div>

    <div class="order-container">
        <?php if ($orders->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>On Order</th>
                    <th>Track</th>
                </tr>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <?php
                    $item_sql = "SELECT * FROM order_items WHERE order_id=?";
                    $item_stmt = $conn->prepare($item_sql);
                    $item_stmt->bind_param("i", $order['id']);
                    $item_stmt->execute();
                    $items = $item_stmt->get_result();
                    $firstItem = $items->fetch_assoc();
                    ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td>
                            <?php if ($firstItem): ?>
                                <img src="img/products/<?php echo $firstItem['product_image']; ?>" alt="">
                                <div>
                                    <strong><?php echo $firstItem['product_name']; ?></strong><br>
                                    ₹<?php echo $firstItem['price']; ?> × <?php echo $firstItem['quantity']; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $order['created_at']; ?></td>
                        <td>
                            <a href="track_order.php?invoice=<?php echo $order['invoice_no']; ?>">
                                <button class="track-btn">Track Order</button>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="order-empty">
                <p><i class="fa-solid fa-box-open"></i> You have not placed any orders yet.</p>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>