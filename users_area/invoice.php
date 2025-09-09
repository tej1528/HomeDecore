<?php
include('../admin/conection.php');
session_start();

// Get invoice number from URL
$invoice_no = $_GET['invoice'] ?? '';
if (!$invoice_no) {
    die("Invalid Invoice Request!");
}

// Fetch order from database
$order_query = "SELECT * FROM orders WHERE invoice_no='$invoice_no' LIMIT 1";
$res = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($res);

if (!$order) {
    die("Invoice not found!");
}

// Fetch order items
$items_query = "SELECT * FROM order_items WHERE invoice_no='$invoice_no'";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice <?php echo $order['invoice_no']; ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #eafaf1;
            margin: 0;
            padding: 20px;
        }

        .invoice-box {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            border: 2px solid #27ae60;
            background-color: #fff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid #27ae60;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        header .logo img {
            max-width: 180px;
        }

        .company-info {
            text-align: right;
            font-size: 14px;
            color: #333;
        }

        .invoice-title {
            text-align: center;
            font-size: 36px;
            color: #27ae60;
            font-weight: bold;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .user-details {
            display: flex;
            justify-content: space-between;
            background: #f0fff4;
            border: 1px solid #27ae60;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .user-details div {
            width: 48%;
        }

        .user-details h4 {
            color: #27ae60;
            margin-bottom: 10px;
            border-bottom: 2px solid #27ae60;
            padding-bottom: 5px;
        }

        .user-details p {
            margin: 5px 0;
            font-size: 14px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            border-radius: 10px;
            overflow: hidden;
        }

        table th,
        table td {
            padding: 12px;
            text-align: center;
            font-size: 14px;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #27ae60;
            color: #fff;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f0fff4;
        }

        table img {
            max-width: 80px;
            border-radius: 5px;
        }

        .totals {
            text-align: right;
            font-size: 16px;
            margin-top: 20px;
        }

        .totals h3 {
            color: #27ae60;
            font-size: 24px;
            margin-top: 10px;
        }

        footer {
            text-align: center;
            font-size: 14px;
            color: #555;
            border-top: 2px solid #27ae60;
            padding-top: 15px;
            margin-top: 40px;
        }

        .btns {
            text-align: center;
            margin-bottom: 20px;
        }

        .btns a,
        .btns button {
            background: #27ae60;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btns a:hover,
        .btns button:hover {
            background: #219150;
        }

        @media print {
            .btns {
                display: none;
            }

            body {
                background-color: #fff;
            }

            .invoice-box {
                box-shadow: none;
                border: 1px solid #27ae60;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-box">

        <header>
            <div class="logo">
                <img src="../img/logo/pstlog5.png" alt="Company Logo">
            </div>
            <div class="company-info">
                <strong>PST Home Decor</strong><br>
                psthomedecor@gmail.com<br>
                +123 456 789<br>
                www.psthomedecor.com
            </div>
        </header>

        <div class="invoice-title">Invoice</div>

        <div class="user-details">
            <div>
                <h4>Customer Info</h4>
                <p><strong>Name:</strong> <?php echo $order['name']; ?></p>
                <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                <p><strong>Address:</strong> <?php echo $order['address'] . " - " . $order['pincode']; ?></p>
            </div>
            <div>
                <h4>Order Info</h4>
                <p><strong>Invoice No:</strong> <?php echo $order['invoice_no']; ?></p>
                <p><strong>Date:</strong> <?php echo date("d-m-Y", strtotime($order['created_at'])); ?></p>
                <p><strong>Payment Mode:</strong> <?php echo $order['payment_mode']; ?></p>
                <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
                <p><strong>Tracking No:</strong> <?php echo $order['tracking_no']; ?></p>
            </div>
        </div>

        <table>
            <tr>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
            <?php
            $subtotal = 0;
            while ($item = mysqli_fetch_assoc($items_result)) {
                $line_total = $item['price'] * $item['quantity'];
                $subtotal += $line_total;
                echo "<tr>
                <td><img src='../img/{$item['product_image']}'></td>
                <td>{$item['product_name']}</td>
                <td>Rs. " . number_format($item['price'], 2) . "</td>
                <td>{$item['quantity']}</td>
                <td>Rs. " . number_format($line_total, 2) . "</td>
              </tr>";
            }
            ?>
        </table>

        <div class="totals">
            <p>Sub Total: Rs. <?php echo number_format($subtotal, 2); ?></p>
            <p>Tax (10%): Rs. <?php echo number_format($subtotal * 0.10, 2); ?></p>
            <p>Discount (5%): Rs. <?php echo number_format($subtotal * 0.05, 2); ?></p>
            <h3>Total Due: Rs. <?php echo number_format($subtotal + ($subtotal * 0.10) - ($subtotal * 0.05), 2); ?></h3>
        </div>

        <footer>
            Thank you for shopping with PST Home Decor!<br>
            Bringing elegance to your home.
        </footer>
        <!-- Action Buttons -->
        <div class="btns">
            <button onclick="window.print()">🖨 Print</button>
            <a href="download_invoice.php?invoice=<?php echo $order['invoice_no']; ?>">⬇ Download PDF</a>
        </div>

    </div>

</body>

</html>