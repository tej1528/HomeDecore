<?php
include('../admin/conection.php');

$invoice_no = $_GET['invoice'] ?? '';
if(!$invoice_no) die("Invalid Invoice!");

$order_query = "SELECT * FROM orders WHERE invoice_no='$invoice_no' LIMIT 1";
$order_res = mysqli_query($conn,$order_query);
$order = mysqli_fetch_assoc($order_res);
if(!$order) die("Invoice not found!");

// Base64 logo
$logo_path = realpath('../img/logo/pstlog5.png');
$logo_data = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/png;base64,'.$logo_data;

// Fetch order items
$items_res = mysqli_query($conn,"SELECT * FROM order_items WHERE invoice_no='$invoice_no'");
$items = [];
while($row = mysqli_fetch_assoc($items_res)){
    $row['product_image'] = 'data:image/png;base64,'.base64_encode(file_get_contents(realpath('../img/'.$row['product_image'])));
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice <?php echo $invoice_no; ?></title>
<style>
body { font-family: Arial,sans-serif; background: #f4f4f4; }
.invoice-box { max-width: 800px; margin: 20px auto; padding: 25px; background: #fff; border: 1px solid #eee; }
header { background:#27ae60; color:white; padding:20px; border-radius:10px 10px 0 0; text-align:center; }
header img { max-width:180px; margin-bottom:10px; }
h2 { text-align:center; color:#333; }
.user-details { background:#dff0d8; padding:15px; border-radius:8px; margin:20px 0; }
table { width:100%; border-collapse: collapse; }
table th, table td { border:1px solid #ddd; padding:10px; text-align:left; }
table th { background:#2ecc71; color:white; }
.total { text-align:right; margin-top:20px; }
footer { text-align:center; margin-top:30px; color:#777; font-size:14px; border-top:1px solid #eee; padding-top:15px; }
.product-img { max-width:70px; border-radius:5px; }
</style>
</head>
<body>
<div class="invoice-box">
<header>
    <img src="<?php echo $logo_src; ?>" alt="Logo">
    <h2>Invoice</h2>
</header>

<div class="user-details">
<strong>Invoice No:</strong> <?php echo $order['invoice_no']; ?><br>
<strong>Date:</strong> <?php echo date("d-m-Y",strtotime($order['created_at'])); ?><br>
<strong>Name:</strong> <?php echo $order['name']; ?><br>
<strong>Email:</strong> <?php echo $order['email']; ?><br>
<strong>Phone:</strong> <?php echo $order['phone']; ?><br>
<strong>Address:</strong> <?php echo $order['address'].' - '.$order['pincode']; ?>
</div>

<table>
<tr>
<th>Product</th>
<th>Image</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>
<?php
$subtotal = 0;
foreach($items as $item){
    $line_total = $item['price'] * $item['quantity'];
    $subtotal += $line_total;
    echo "<tr>
    <td>{$item['product_name']}</td>
    <td><img src='{$item['product_image']}' class='product-img'></td>
    <td>Rs.".number_format($item['price'],2)."</td>
    <td>{$item['quantity']}</td>
    <td>Rs.".number_format($line_total,2)."</td>
    </tr>";
}
?>
</table>

<div class="total">
<p>Sub Total: Rs. <?php echo number_format($subtotal,2); ?></p>
<p>Tax (11%): Rs. <?php echo number_format($subtotal*0.11,2); ?></p>
<p>Discount (5%): Rs. <?php echo number_format($subtotal*0.05,2); ?></p>
<h3>Total Due: Rs. <?php echo number_format($subtotal+($subtotal*0.11)-($subtotal*0.05),2); ?></h3>
</div>

<footer>Thank You For Your Business | PST Home Decor</footer>
</div>
</body>
</html>
